<?php

namespace App\Http\Requests\episodes;

use Illuminate\Foundation\Http\FormRequest;

class StorePresenterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المقدم مطلوب',
            'title.required' => 'المسمى الوظيفي مطلوب',
        ];
    }
}