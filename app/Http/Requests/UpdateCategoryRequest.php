<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'  => 'required|string|max:191',
            'slug'  => [
                'required',
                'string',
                'max:191',
                Rule::unique('categories', 'slug')->ignore($this->category)
            ],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5012',
        ];
    }
}
