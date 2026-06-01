<?php

namespace App\Http\Requests\Configuration;

use Illuminate\Foundation\Http\FormRequest;

class ConfigurationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'configurations' => 'required|array',
            'configurations.*.key' => 'required|string|max:100',
            'configurations.*.value' => 'nullable|string',
        ];
    }
}