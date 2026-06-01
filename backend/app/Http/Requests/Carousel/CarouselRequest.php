<?php

namespace App\Http\Requests\Carousel;

use Illuminate\Foundation\Http\FormRequest;

class CarouselRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH') || $this->route('carousel');

        return [
            'title' => 'nullable|string|max:200',
            'subtitle' => 'nullable|string|max:200',
            'image' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:2048',
            ],
            'link_url' => 'nullable|string|max:255', // <-- GANTI: dari url jadi string
            'is_active' => 'boolean',
            'display_order' => 'integer|min:0',
        ];
    }
}