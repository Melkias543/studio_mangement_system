<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateScheduleRequest extends FormRequest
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
            'studio_id' => [
                'sometimes',
                'required',
                'string',
                'uuid',
                Rule::exists('studios', 'id')
            ],
            'start_time' => [
                'sometimes',
                'required',
                'date_format:Y-m-d H:i:s',
                'after:now'
            ],
            'end_time' => [
                'sometimes',
                'required',
                'date_format:Y-m-d H:i:s',
                'after:start_time'
            ],
            'day_of_week' => [
                'sometimes',
                'integer',
                'between:0,6'
            ],
            'status' => [
                'sometimes',
                'string',
                'in:available,booked,unavailable'
            ],
            'recurrence' => [
                'sometimes',
                'array'
            ],
            'recurrence.*' => [
                'integer',
                'between:0,6'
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
            'studio_id.required' => 'Studio ID is required.',
            'studio_id.uuid' => 'Studio ID must be a valid UUID.',
            'studio_id.exists' => 'The selected studio does not exist.',
            'start_time.required' => 'Start time is required.',
            'start_time.date_format' => 'Start time must be in the format Y-m-d H:i:s.',
            'start_time.after' => 'Start time must be in the future.',
            'end_time.required' => 'End time is required.',
            'end_time.date_format' => 'End time must be in the format Y-m-d H:i:s.',
            'end_time.after' => 'End time must be after start time.',
            'day_of_week.between' => 'Day of week must be between 0 (Sunday) and 6 (Saturday).',
            'status.in' => 'Status must be one of: available, booked, unavailable.',
            'recurrence.array' => 'Recurrence must be an array of weekdays.',
            'recurrence.*.between' => 'Each recurrence weekday must be between 0 (Sunday) and 6 (Saturday).'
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
            'studio_id' => 'studio ID',
            'start_time' => 'start time',
            'end_time' => 'end time',
            'day_of_week' => 'day of week',
            'status' => 'status',
            'recurrence' => 'recurrence'
        ];
    }
}
