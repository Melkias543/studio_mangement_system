<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization is handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'weekly_template' => [
                'required',
                'array',
                'min:1'
            ],
            'weekly_template.*.day_of_week' => [
                'required',
                'integer',
                'between:1,7' // 1=Monday, 7=Sunday (as per existing implementation)
            ],
            'weekly_template.*.start_time' => [
                'required',
                'date_format:H:i' // Format: 09:00, 14:30
            ],
            'weekly_template.*.end_time' => [
                'required',
                'date_format:H:i',
                'after:weekly_template.*.start_time'
            ],
            'weekly_template.*.status' => [
                'sometimes',
                'string',
                'in:available,booked,unavailable'
            ],
            'repeat_until' => [
                'sometimes',
                'date',
                'after:today'
            ],
            'start_date' => [
                'sometimes',
                'date',
                'after_or_equal:today'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'weekly_template.required' => 'Weekly template is required.',
            'weekly_template.array' => 'Weekly template must be an array.',
            'weekly_template.min' => 'Weekly template must have at least one time slot.',
            'weekly_template.*.day_of_week.required' => 'Day of week is required for each time slot.',
            'weekly_template.*.day_of_week.between' => 'Day of week must be between 1 (Monday) and 7 (Sunday).',
            'weekly_template.*.start_time.required' => 'Start time is required for each time slot.',
            'weekly_template.*.start_time.date_format' => 'Start time must be in HH:MM format (e.g., 09:00).',
            'weekly_template.*.end_time.required' => 'End time is required for each time slot.',
            'weekly_template.*.end_time.date_format' => 'End time must be in HH:MM format (e.g., 17:00).',
            'weekly_template.*.end_time.after' => 'End time must be after start time.',
            'weekly_template.*.status.in' => 'Status must be one of: available, booked, unavailable.',
            'repeat_until.after' => 'Repeat until date must be in the future.',
            'start_date.after_or_equal' => 'Start date cannot be in the past.'
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'weekly_template' => 'weekly template',
            'weekly_template.*.day_of_week' => 'day of week',
            'weekly_template.*.start_time' => 'start time',
            'weekly_template.*.end_time' => 'end time',
            'weekly_template.*.status' => 'status',
            'repeat_until' => 'repeat until date',
            'start_date' => 'start date'
        ];
    }
}
