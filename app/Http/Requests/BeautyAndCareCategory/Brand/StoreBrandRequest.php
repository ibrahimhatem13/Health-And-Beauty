<?php

namespace App\Http\Requests\BeautyAndCareCategory\Brand;

use Illuminate\Foundation\Http\FormRequest;

class StoreBrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:brands,slug',
            'description' => 'nullable|string',
            'logo' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048',
            'country' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم العلامة التجارية مطلوب',
            'slug.unique' => 'هذا الرابط مستخدم من قبل',
            'logo.required' => 'شعار العلامة التجارية مطلوب',
        ];
    }
}