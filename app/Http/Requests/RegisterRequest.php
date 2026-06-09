<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'regex:/^[a-zA-Z0-9_]+$/', 'confirmed'],
            'phone' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'password.regex' => 'Password must be at least 8 characters, contain uppercase letters, lowercase letters, numbers, and symbols.',
        ];
    }
}
