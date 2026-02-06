<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use App\Models\Studio;
use App\Models\Schedule;
use Carbon\Carbon;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'studio_id' => 'required|uuid|exists:studios,id',
            'schedule_id' => 'required|uuid|exists:schedules,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|nullable',
            'total_price' => 'sometimes|numeric|min:0', 
        ];
    }

    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);
        
        $studio = Studio::find($data['studio_id']);
        $schedule = Schedule::find($data['schedule_id']);
        
        // Validate that schedule belongs to the specified studio
        if ($schedule->studio_id !== $studio->id) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Schedule does not belong to the specified studio'
            ], 422));
        }
        
        // Validate schedule is available
        if ($schedule->status !== 'available') {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Selected schedule is not available for booking'
            ], 422));
        }
        
        // Validate schedule is not in the past
        if (Carbon::parse($schedule->start_time)->isPast()) {
            throw new HttpResponseException(response()->json([
                'success' => false,
                'message' => 'Cannot book past schedules'
            ], 422));
        }

        $hours = $this->calculateDuration($schedule);
        
        // Calculate total price automatically if not provided
        if (!isset($data['total_price'])) {
            $data['total_price'] = $studio->hourly_rate * $hours;
        }
        
        // Auto-generate title if not provided
        if (empty($data['title'])) {
            $data['title'] = $studio->name . ' Session';
        }
        
        // Auto-generate description if not provided
        if (empty($data['description'])) {
            $data['description'] = $this->generateDescription($studio, $schedule, $hours);
        }
        
        return $data;
    }

    /**
     * Calculate duration in hours using reliable manual calculation
     */
    protected function calculateDuration(Schedule $schedule): float
    {
        $startTime = Carbon::parse($schedule->getRawOriginal('start_time'));
        $endTime = Carbon::parse($schedule->getRawOriginal('end_time'));
        
        // Use manual timestamp calculation (Carbon's diffInHours is buggy)
        $hours = ($endTime->timestamp - $startTime->timestamp) / 3600;
        
        \Log::debug('Duration calculation', [
            'schedule_id' => $schedule->id,
            'start_timestamp' => $startTime->timestamp,
            'end_timestamp' => $endTime->timestamp,
            'calculated_hours' => $hours,
            'raw_start' => $schedule->getRawOriginal('start_time'),
            'raw_end' => $schedule->getRawOriginal('end_time')
        ]);
        
        if ($hours <= 0) {
            \Log::warning('Invalid hours calculated, using 1 hour minimum', [
                'schedule_id' => $schedule->id,
                'calculated_hours' => $hours
            ]);
            return 1.0;
        }
        
        return $hours;
    }

    /**
     * Generate descriptive booking description
     */
    protected function generateDescription(Studio $studio, Schedule $schedule, float $hours): string
{
    $startTime = Carbon::parse($schedule->getRawOriginal('start_time'));
    $endTime = Carbon::parse($schedule->getRawOriginal('end_time'));
    
    // Check if booking spans multiple days
    if ($startTime->isSameDay($endTime)) {
        // Same day - show times only
        $timeRange = $startTime->format('g:i A') . ' to ' . $endTime->format('g:i A');
    } else {
        // Multiple days - show full datetime
        $timeRange = $startTime->format('M j, Y g:i A') . ' to ' . $endTime->format('M j, Y g:i A');
    }
    
    return sprintf(
        'Booking at %s - %s (%.1f hours) - $%.2f/hour',
        $studio->name,
        $timeRange,
        $hours,
        $studio->hourly_rate
    );
}

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validation errors',
            'errors' => $validator->errors()
        ], 422));
    }
}