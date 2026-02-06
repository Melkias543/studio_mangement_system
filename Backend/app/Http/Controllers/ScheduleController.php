<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Studio;
use App\Http\Requests\StoreScheduleRequest;
use App\Http\Requests\UpdateScheduleRequest;
use App\Http\Requests\BulkStoreScheduleRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    /**
     * Display a listing of schedules for a specific studio.
     * 
     * @param Studio $studio
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Studio $studio, Request $request): JsonResponse
    {
        try {
            $query = $studio->schedules();

            // Filter by date if provided
            if ($request->has('date')) {
                $date = Carbon::parse($request->date);
                $query->whereDate('start_time', $date);
            }

            // Filter by status if provided
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            $schedules = $query->orderBy('start_time')->get();

            return response()->json([
                'success' => true,
                'data' => $schedules->map(function ($schedule) {
                    return [
                        'id' => $schedule->id,
                        'start_time' => $schedule->start_time->toISOString(),
                        'end_time' => $schedule->end_time->toISOString(),
                        'status' => $schedule->status,
                    ];
                })
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch schedules',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created schedule for a studio.
     * 
     * @param Studio $studio
     * @param StoreScheduleRequest $request
     * @return JsonResponse
     */
    public function store(Studio $studio, StoreScheduleRequest $request): JsonResponse
    {
        try {
            // Check for overlapping schedules
            $overlapping = $studio->schedules()
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                          ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                          ->orWhere(function ($q) use ($request) {
                              $q->where('start_time', '<=', $request->start_time)
                                ->where('end_time', '>=', $request->end_time);
                          });
                })
                ->exists();

            if ($overlapping) {
                return response()->json([
                    'success' => false,
                    'message' => 'Schedule overlaps with existing time slot'
                ], 422);
            }

            $schedule = $studio->schedules()->create([
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'status' => $request->status ?? 'available',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Schedule created successfully',
                'data' => [
                    'id' => $schedule->id,
                    'start_time' => $schedule->start_time->toISOString(),
                    'end_time' => $schedule->end_time->toISOString(),
                    'status' => $schedule->status,
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create schedule',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified schedule.
     * 
     * @param Schedule $schedule
     * @return JsonResponse
     */
    public function show(Schedule $schedule): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $schedule->id,
                    'start_time' => $schedule->start_time->toISOString(),
                    'end_time' => $schedule->end_time->toISOString(),
                    'status' => $schedule->status,
                    'studio' => [
                        'id' => $schedule->studio->id,
                        'name' => $schedule->studio->name,
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch schedule',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified schedule.
     * 
     * @param UpdateScheduleRequest $request
     * @param Schedule $schedule
     * @return JsonResponse
     */
    public function update(UpdateScheduleRequest $request, Schedule $schedule): JsonResponse
    {
        try {
            // Check for overlapping schedules (excluding current schedule)
            if ($request->has('start_time') || $request->has('end_time')) {
                $startTime = $request->start_time ?? $schedule->start_time;
                $endTime = $request->end_time ?? $schedule->end_time;

                $overlapping = $schedule->studio->schedules()
                    ->where('id', '!=', $schedule->id)
                    ->where(function ($query) use ($startTime, $endTime) {
                        $query->whereBetween('start_time', [$startTime, $endTime])
                              ->orWhereBetween('end_time', [$startTime, $endTime])
                              ->orWhere(function ($q) use ($startTime, $endTime) {
                                  $q->where('start_time', '<=', $startTime)
                                    ->where('end_time', '>=', $endTime);
                              });
                    })
                    ->exists();

                if ($overlapping) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Schedule overlaps with existing time slot'
                    ], 422);
                }
            }

            $schedule->update($request->only(['start_time', 'end_time', 'status']));

            return response()->json([
                'success' => true,
                'message' => 'Schedule updated successfully',
                'data' => [
                    'id' => $schedule->id,
                    'start_time' => $schedule->start_time->toISOString(),
                    'end_time' => $schedule->end_time->toISOString(),
                    'status' => $schedule->status,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update schedule',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified schedule.
     * 
     * @param Schedule $schedule
     * @return JsonResponse
     */
    public function destroy(Schedule $schedule): JsonResponse
    {
        try {
            $schedule->delete();

            return response()->json([
                'success' => true,
                'message' => 'Schedule deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete schedule',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk create schedules for a studio using weekly template
     * 
     * @param Studio $studio
     * @param BulkStoreScheduleRequest $request
     * @return JsonResponse
     */
    public function bulkStore(Studio $studio, BulkStoreScheduleRequest $request): JsonResponse
    {
        try {
            // Set default values
            $startDate = $request->input('start_date', Carbon::today());
            $repeatUntil = $request->input('repeat_until', Carbon::today()->addYear());
            $weeklyTemplate = $request->input('weekly_template');

            // Validate that start_date is not in the past
            if (Carbon::parse($startDate)->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Start date cannot be in the past'
                ], 422);
            }

            // Validate that repeat_until is after start_date
            if (Carbon::parse($repeatUntil)->lte(Carbon::parse($startDate))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Repeat until date must be after start date'
                ], 422);
            }

            // Use database transaction for bulk operations
            $createdSchedules = [];
            $skippedSchedules = [];
            $errors = [];

            \DB::transaction(function () use ($studio, $weeklyTemplate, $startDate, $repeatUntil, &$createdSchedules, &$skippedSchedules, &$errors) {
                $currentDate = Carbon::parse($startDate);
                $endDate = Carbon::parse($repeatUntil);

                while ($currentDate->lte($endDate)) {
                    foreach ($weeklyTemplate as $template) {
                        $dayOfWeek = $template['day_of_week'];
                        
                        // Check if current date matches the template day
                        if ($currentDate->dayOfWeek === $dayOfWeek) {
                            // Create the full datetime by combining date and time
                            $startDateTime = $currentDate->copy()->setTimeFromTimeString($template['start_time']);
                            $endDateTime = $currentDate->copy()->setTimeFromTimeString($template['end_time']);

                            // Skip if this would create a past schedule
                            if ($startDateTime->isPast()) {
                                continue;
                            }

                            // Check if schedule already exists for this time slot
                            $existingSchedule = $studio->schedules()
                                ->where('start_time', $startDateTime)
                                ->where('end_time', $endDateTime)
                                ->first();

                            if ($existingSchedule) {
                                $skippedSchedules[] = [
                                    'date' => $currentDate->format('Y-m-d'),
                                    'start_time' => $template['start_time'],
                                    'end_time' => $template['end_time'],
                                    'reason' => 'Schedule already exists'
                                ];
                                continue;
                            }

                            // Check for overlapping schedules
                            $overlapping = $studio->schedules()
                                ->where(function ($query) use ($startDateTime, $endDateTime) {
                                    $query->whereBetween('start_time', [$startDateTime, $endDateTime])
                                          ->orWhereBetween('end_time', [$startDateTime, $endDateTime])
                                          ->orWhere(function ($q) use ($startDateTime, $endDateTime) {
                                              $q->where('start_time', '<=', $startDateTime)
                                                ->where('end_time', '>=', $endDateTime);
                                          });
                                })
                                ->exists();

                            if ($overlapping) {
                                $skippedSchedules[] = [
                                    'date' => $currentDate->format('Y-m-d'),
                                    'start_time' => $template['start_time'],
                                    'end_time' => $template['end_time'],
                                    'reason' => 'Overlaps with existing schedule'
                                ];
                                continue;
                            }

                            try {
                                $schedule = $studio->schedules()->create([
                                    'start_time' => $startDateTime,
                                    'end_time' => $endDateTime,
                                    'status' => $template['status'] ?? 'available',
                                ]);

                                $createdSchedules[] = [
                                    'id' => $schedule->id,
                                    'date' => $currentDate->format('Y-m-d'),
                                    'day_of_week' => $currentDate->format('l'),
                                    'start_time' => $startDateTime->toISOString(),
                                    'end_time' => $endDateTime->toISOString(),
                                    'status' => $schedule->status,
                                ];

                            } catch (\Exception $e) {
                                $errors[] = "Failed to create schedule for {$currentDate->format('Y-m-d')} {$template['start_time']}-{$template['end_time']}: " . $e->getMessage();
                            }
                        }
                    }

                    // Move to next week
                    $currentDate->addWeek();
                }
            });

            // Prepare response
            $response = [
                'success' => true,
                'message' => 'Weekly schedule template applied successfully',
                'data' => [
                    'studio_id' => $studio->id,
                    'studio_name' => $studio->name,
                    'template_applied_from' => Carbon::parse($startDate)->format('Y-m-d'),
                    'template_repeated_until' => Carbon::parse($repeatUntil)->format('Y-m-d'),
                    'total_weeks' => Carbon::parse($startDate)->diffInWeeks(Carbon::parse($repeatUntil)) + 1,
                    'schedules_created' => count($createdSchedules),
                    'schedules_skipped' => count($skippedSchedules),
                    'created_schedules' => $createdSchedules,
                ]
            ];
            // Include skipped schedules and errors if any
            if (!empty($skippedSchedules)) {
                $response['data']['skipped_schedules'] = $skippedSchedules;
            }
            
            if (!empty($errors)) {
                $response['warnings'] = $errors;
            }

            return response()->json($response, 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create weekly schedule template',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get day of week constants for API documentation
     * 
     * @return JsonResponse
     */
    public function getDayOfWeekConstants(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'day_of_week_mapping' => [
                    1 => 'Monday',
                    2 => 'Tuesday', 
                    3 => 'Wednesday',
                    4 => 'Thursday',
                    5 => 'Friday',
                    6 => 'Saturday',
                    7 => 'Sunday'
                ],
                'note' => 'Use these integer values in the weekly_template.day_of_week field'
            ]
        ]);
    }
}
