<?php

namespace App\Http\Requests\FashionAndEleganceCategory\Subcategory;

use Illuminate\Foundation\Http\FormRequest;

class StoreFashionSubcategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:fashion_subcategories,slug',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'التصنيف الرئيسي مطلوب',
            'name.required' => 'الاسم مطلوب',
            'slug.unique' => 'هذا الرابط مستخدم من قبل',
        ];
    }
}