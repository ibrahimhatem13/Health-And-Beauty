<?php

namespace App\Http\Requests\FashionAndEleganceCategory\ShortVideo;

use Illuminate\Foundation\Http\FormRequest;

class StoreFashionShortVideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'video' => 'required|file|mimes:mp4,mov,avi|max:102400', // 100MB max
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'video.required' => 'ملف الفيديو مطلوب',
            'video.mimes' => 'صيغة الفيديو غير مدعومة',
            'video.max' => 'حجم الفيديو كبير جداً (الحد الأقصى 100 ميجا)',
            'thumbnail.required' => 'صورة الفيديو مطلوبة',
        ];
    }
}