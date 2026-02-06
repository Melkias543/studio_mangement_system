<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStaffProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'user_id' => 'required|uuid|exists:users,id',
            'studio_id' => 'required|uuid|exists:studios,id',
            'staff_role' => 'nullable|string|max:120',
            'hourly_rate' => 'nullable|numeric|min:0',
            'is_active' => 'nullable|boolean|default:true',
        ];
    }
}
