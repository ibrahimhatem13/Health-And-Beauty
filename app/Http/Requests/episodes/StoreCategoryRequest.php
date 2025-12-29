<?php

namespace App\Http\Requests\Episodes;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:categories,name',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'order' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم القسم مطلوب',
            'name.unique' => 'اسم القسم موجود بالفعل',
            'image.image' => 'يجب أن يكون الملف صورة',
            'image.max' => 'حجم الصورة كبير جداً (الحد الأقصى 5 ميجا)',
        ];
    }
}