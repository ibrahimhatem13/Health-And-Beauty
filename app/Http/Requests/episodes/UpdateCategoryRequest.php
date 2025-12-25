<?php

namespace App\Http\Requests\episodes;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route('id');
        
        return [
            'name' => 'sometimes|string|max:255|unique:categories,name,' . $categoryId,
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'order' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'اسم القسم موجود بالفعل',
            'image.image' => 'يجب أن يكون الملف صورة',
        ];
    }
}