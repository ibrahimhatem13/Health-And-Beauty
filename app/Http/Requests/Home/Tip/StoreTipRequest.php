<?php

namespace App\Http\Requests\Home\Tip;

use Illuminate\Foundation\Http\FormRequest;

class StoreTipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'doctor_id' => 'nullable|exists:doctors,id',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان النصيحة مطلوب',
            'image.required' => 'صورة النصيحة مطلوبة',
            'doctor_id.exists' => 'الدكتور غير موجود',
        ];
    }
}