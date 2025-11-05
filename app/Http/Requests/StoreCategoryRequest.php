<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'  => 'required|string|max:191',
            'slug'  => 'required|string|max:191|unique:categories,slug',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5012'
        ];
    }
}
