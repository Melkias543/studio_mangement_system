<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;
use App\Models\Booking;
use App\Models\Studio;
use App\Models\Schedule;
use Carbon\Carbon;

class UpdateBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $booking = Booking::find($this->route('id'));
        return $booking && $booking->user_id === auth()->id();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'studio_id' => 'sometimes|uuid|exists:studios,id',
            'schedule_id' => 'sometimes|uuid|exists:schedules,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|nullable',
            'total_price' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:pending,confirmed,cancelled,completed',
        ];
    }

    /**
     * Get the validated data with optional auto-updates.
     */
    public function validated($key = null, $default = null)
    {
        $data = parent::validated($key, $default);
        
        if (isset($data['studio_id']) || isset($data['schedule_id'])) {
            $booking = Booking::find($this->route('id'));
            
            $studioId = $data['studio_id'] ?? $booking->studio_id;
            $scheduleId = $data['schedule_id'] ?? $booking->schedule_id;
            
            $studio = Studio::find($studioId);
            $schedule = Schedule::find($scheduleId);
            
            if (isset($data['studio_id']) && !isset($data['title'])) {
                $data['title'] = $studio->name . ' Session';
            }
            
            if ((isset($data['studio_id']) || isset($data['schedule_id'])) && !isset($data['description'])) {
                $startTime = Carbon::parse($schedule->start_time);
                $endTime = Carbon::parse($schedule->end_time);
                
                $data['description'] = 'Booking at ' . $studio->name . 
                                      ' on ' . $startTime->format('M j, Y') . 
                                      ' from ' . $startTime->format('g:i A') . 
                                      ' to ' . $endTime->format('g:i A');
            }
        }
        
        return $data;
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validation errors',
            'errors' => $validator->errors()
        ], 422));
    }
}