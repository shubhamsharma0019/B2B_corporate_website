<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Allow request?
     */
    public function authorize(): bool
    {
        return true; // allow everyone to submit contact form
    }

    /**
     * Validation Rules
     */
    public function rules(): array
    {
        return [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'message' => 'required|string|min:10|max:1000',
        ];
    }

    /**
     * Custom Error Messages
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Email is required.',
            'email.email' => 'Enter a valid email address.',
            'message.required' => 'Please write your message.',
            'message.min' => 'Message must be at least 10 characters.',
        ];
    }
}