<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => 'sometimes|string|max:100',
            'email' => [
                'sometimes',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($this->user()->id),
            ],
            'username' => [
                'sometimes',
                'string',
                'min:3',
                'max:50',
                Rule::unique('users', 'username')->ignore($this->user()->id),
            ],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
            'current_password' => 'required_with:password|current_password',
            'password' => 'nullable|string|min:6|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'avatar.max' => 'Ukuran foto maksimal 1MB.',
        ];
    }
}