<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    /**
     * Authorize request
     */
    public function authorize(): bool
    {
        return true; // allow admin (middleware already protects route)
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'description' => 'required|string|min:20',
        ];
    }

    /**
     * Custom error messages
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Service title is required.',
            'description.required' => 'Full description is required.',
            'description.min' => 'Description must be at least 20 characters.',
        ];
    }
}