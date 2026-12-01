<?php

namespace App\Http\Requests;

use App\Enums\SessionBookingCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSessionBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'category' => ['required', 'string', Rule::in(SessionBookingCategory::values())],
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')->where('is_active', true)],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'service_id.required' => 'Please select a program.',
            'service_id.exists' => 'Please select a valid program.',
            'category.in' => 'Please select a valid category.',
        ];
    }
}
