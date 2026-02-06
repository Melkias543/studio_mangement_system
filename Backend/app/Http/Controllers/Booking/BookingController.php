<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use Spatie\Activitylog\Models\Activity;

class BookingController extends Controller
{
    /**
     * Debug method to test authentication
     */
    public function debugAuth(): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                    'auth_guard' => 'sanctum',
                    'user' => null
                ], 401);
            }

            return response()->json([
                'success' => true,
                'message' => 'User authenticated successfully',
                'auth_guard' => 'sanctum',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->full_name,
                    'email' => $user->email,
                    'roles' => $user->roles->pluck('name'),
                    'studio_id' => $user->studio_id ?? null
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Get all bookings for authenticated user
    public function index(): JsonResponse
{
    try {
        $user = auth('sanctum')->user();
        
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
        }
        
        if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
            // Both super_admin and admin can see ALL bookings
            $bookings = Booking::with(['studio', 'schedule', 'equipment', 'staff'])->get();
        } else {
            // Regular users only see their own bookings
            $bookings = Booking::with(['studio', 'schedule', 'equipment', 'staff'])
                ->where('user_id', $user->id)
                ->get();
        }

        if ($bookings->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No bookings found'], 404);
        }

        return response()->json(['success' => true, 'data' => $bookings], 200);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
    }
}

    // Create new booking
    public function store(StoreBookingRequest $request): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
            }

            $data = $request->validated();
            $data['user_id'] = $user->id;

            // Check schedule validity
            $schedule = Schedule::where('id', $data['schedule_id'])
                ->where('studio_id', $data['studio_id'])
                ->where('status', 'available')
                ->first();

            if (!$schedule) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected schedule is invalid or already booked'
                ], 422);
            }

            $booking = Booking::create($data);

            // Lock schedule
            $schedule->update(['status' => 'booked']);

            // Log the booking creation
            activity()
                ->causedBy($user)
                ->performedOn($booking)
                ->withProperties([
                    'studio_name' => $booking->studio->name ?? 'Unknown Studio',
                    'schedule_time' => $schedule->start_time ?? 'Unknown Time',
                    'total_price' => $booking->total_price,
                ])
                ->log('Booking created');

            return response()->json([
                'success' => true,
                'message' => 'Booking created successfully',
                'data' => $booking->load(['studio', 'schedule', 'equipment', 'staff'])
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Get single booking
    public function show($id): JsonResponse
    {
        try {
            $booking = Booking::with(['studio', 'schedule', 'equipment', 'staff'])->find($id);
            if (!$booking) {
                return response()->json(['success' => false, 'message' => 'Booking not found'], 404);
            }

            $user = auth('sanctum')->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
            }
            
            if (!$user->hasRole('super_admin') && !$user->hasRole('admin') && $booking->user_id !== $user->id) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
            }

            return response()->json(['success' => true, 'data' => $booking], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Update booking
    public function update(UpdateBookingRequest $request, $id): JsonResponse
    {
        try {
            $booking = Booking::find($id);
            if (!$booking) {
                return response()->json(['success' => false, 'message' => 'Booking not found'], 404);
            }

            $user = auth('sanctum')->user();
            if (!$user) return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);

            if (!$user->hasRole('super_admin') && !$user->hasRole('admin') && $booking->user_id !== $user->id) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
            }

            $booking->update($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Booking updated successfully',
                'data' => $booking->load(['studio', 'schedule', 'equipment', 'staff'])
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Delete booking
    public function destroy($id): JsonResponse
    {
        try {
            $booking = Booking::find($id);
            if (!$booking) return response()->json(['success' => false, 'message' => 'Booking not found'], 404);

            $user = auth('sanctum')->user();
            if (!$user) return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);

            if (!$user->hasRole('super_admin') && !$user->hasRole('admin') && $booking->user_id !== $user->id) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
            }

            // Free up schedule if deleted
            if ($booking->schedule) {
                $booking->schedule->update(['status' => 'available']);
            }

            $booking->delete();

            return response()->json(['success' => true, 'message' => 'Booking deleted successfully'], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Cancel booking
    public function cancel($id): JsonResponse
    {
        try {
            $booking = Booking::with('schedule')->find($id);
            if (!$booking) return response()->json(['success' => false, 'message' => 'Booking not found'], 404);

            $user = auth('sanctum')->user();
            if (!$user) return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);

            if (!$user->hasRole('super_admin') && !$user->hasRole('admin') && $booking->user_id !== $user->id) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
            }

            $booking->update(['status' => 'cancelled']);
            if ($booking->schedule) {
                $booking->schedule->update(['status' => 'available']);
            }

            // Log the booking cancellation
            activity()
                ->causedBy($user)
                ->performedOn($booking)
                ->withProperties([
                    'studio_name' => $booking->studio->name ?? 'Unknown Studio',
                    'previous_status' => 'pending',
                    'new_status' => 'cancelled',
                ])
                ->log('Booking cancelled');

            return response()->json(['success' => true, 'message' => 'Booking cancelled successfully', 'data' => $booking], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Confirm booking
    public function confirm($id): JsonResponse
    {
        try {
            $booking = Booking::find($id);
            if (!$booking) return response()->json(['success' => false, 'message' => 'Booking not found'], 404);

            $user = auth('sanctum')->user();
            if (!$user) return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
            
            if (!$user->hasRole('super_admin') && !$user->hasRole('admin')) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
            }

            $booking->update(['status' => 'confirmed']);

            return response()->json(['success' => true, 'message' => 'Booking confirmed successfully', 'data' => $booking], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Complete booking
    public function complete($id): JsonResponse
    {
        try {
            $booking = Booking::find($id);
            if (!$booking) return response()->json(['success' => false, 'message' => 'Booking not found'], 404);

            $user = auth('sanctum')->user();
            if (!$user) return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
            
            if (!$user->hasRole('super_admin') && !$user->hasRole('admin')) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access'], 403);
            }

            $booking->update(['status' => 'completed']);

            return response()->json(['success' => true, 'message' => 'Booking completed successfully', 'data' => $booking], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Check availability via schedule
    public function checkAvailability(Request $request): JsonResponse
{
    try {
        // Validate inputs
        $validated = $request->validate([
            'studio_id'   => 'required|uuid|exists:studios,id',
            'schedule_id' => 'required|uuid|exists:schedules,id',
        ]);

        // Ensure the schedule belongs to the provided studio
        $schedule = Schedule::where('id', $validated['schedule_id'])
            ->where('studio_id', $validated['studio_id'])
            ->first();

        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'Schedule does not belong to the given studio.',
            ], 422);
        }

        // Optional: block booking past time slots
        if ($schedule->start_time && $schedule->start_time->isPast()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'available' => false,
                    'message' => 'Schedule time is in the past.',
                    'schedule' => [
                        'id' => $schedule->id,
                        'start_time' => $schedule->start_time->toISOString(),
                        'end_time'   => $schedule->end_time->toISOString(),
                        'status'     => $schedule->status,
                    ],
                ],
            ], 200);
        }

        // Not available if schedule is marked booked OR a non-cancelled booking already references it
        $alreadyBooked = $schedule->status === 'booked'
            || Booking::where('schedule_id', $schedule->id)
                ->where('status', '!=', 'cancelled')
                ->exists();

        return response()->json([
            'success' => true,
            'data' => [
                'available' => !$alreadyBooked,
                'message' => $alreadyBooked
                    ? 'Schedule is not available'
                    : 'Schedule is available',
                'schedule' => [
                    'id' => $schedule->id,
                    'start_time' => $schedule->start_time->toISOString(),
                    'end_time'   => $schedule->end_time->toISOString(),
                    'status'     => $schedule->status,
                ],
            ],
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        throw $e; // keep Laravel’s 422 response format
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Something went wrong',
            'error' => $e->getMessage(),
        ], 500);
    }
}


    // Get studio bookings (for admin)
    public function studioBookings($studioId): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            if (!$user) return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
            
            if ($user->hasRole('admin') && $user->studio_id != $studioId) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access to this studio'], 403);
            }

            $bookings = Booking::with(['user', 'schedule', 'equipment', 'staff'])
                ->where('studio_id', $studioId)
                ->get();

            return response()->json(['success' => true, 'data' => $bookings], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Get studio calendar
    public function studioCalendar($studioId): JsonResponse
    {
        try {
            $user = auth('sanctum')->user();
            if (!$user) return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
            
            if ($user->hasRole('admin') && $user->studio_id != $studioId) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access to this studio'], 403);
            }

            $bookings = Booking::with(['user', 'schedule'])
                ->where('studio_id', $studioId)
                ->where('status', '!=', 'cancelled')
                ->get();

            return response()->json(['success' => true, 'data' => $bookings], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Get booking reports (super admin only)
    public function reports(): JsonResponse
    {
        try {
            $reports = [
                'total_bookings' => Booking::count(),
                'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
                'completed_bookings' => Booking::where('status', 'completed')->count(),
                'cancelled_bookings' => Booking::where('status', 'cancelled')->count(),
                'revenue' => Booking::where('status', 'completed')->sum('total_price'),
                'monthly_stats' => $this->getMonthlyStats()
            ];

            return response()->json(['success' => true, 'data' => $reports], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Get revenue reports
    public function revenueReports(): JsonResponse
    {
        try {
            $revenueData = Booking::where('status', 'completed')
                ->selectRaw('SUM(total_price) as total_revenue, studio_id')
                ->groupBy('studio_id')
                ->with('studio')
                ->get();

            return response()->json(['success' => true, 'data' => $revenueData], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Get calendar for all bookings (super admin only)
    public function calendar(): JsonResponse
    {
        try {
            $bookings = Booking::with(['studio', 'user', 'schedule'])
                ->where('status', '!=', 'cancelled')
                ->get();

            return response()->json(['success' => true, 'data' => $bookings], 200);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    // Helper method for monthly stats
    private function getMonthlyStats()
    {
        return Booking::selectRaw('
                YEAR(created_at) as year,
                MONTH(created_at) as month,
                COUNT(*) as total_bookings,
                SUM(CASE WHEN status = "completed" THEN total_price ELSE 0 END) as revenue
            ')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();
    }
}
