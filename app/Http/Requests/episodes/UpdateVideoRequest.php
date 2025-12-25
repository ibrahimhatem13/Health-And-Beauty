<?php

namespace App\Http\Requests\episodes;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVideoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'category_id' => 'sometimes|exists:categories,id',
            'title' => 'sometimes|string|max:255',
            'episode_number' => 'sometimes|integer',
            'description' => 'nullable|string',
            'video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:1024000',
            'video_url' => 'prohibited', // ❌ امنع إرسال video_url مباشرة

            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'order' => 'nullable|integer',

            // المقدم
            'presenter_id' => 'nullable|exists:presenters,id',
            'presenter.name' => 'nullable|string|max:255',
            'presenter.title' => 'nullable|string|max:255',
            'presenter.bio' => 'nullable|string',
            'presenter.image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',

            // الضيوف
            'existing_guests' => 'nullable|array',
            'existing_guests.*' => 'exists:presenters,id',
            'new_guests' => 'nullable|array',
            'new_guests.*.name' => 'required|string|max:255',
            'new_guests.*.title' => 'required|string|max:255',
            'new_guests.*.bio' => 'nullable|string',
            'new_guests.*.image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'category_id.exists' => 'القسم غير موجود',
            'video.mimes' => 'صيغة الفيديو غير مدعومة',
            'video.max' => 'حجم الفيديو كبير جداً (الحد الأقصى 1 جيجا)',
        ];
    }
}
