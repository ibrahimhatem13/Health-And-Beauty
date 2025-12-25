<?php

namespace App\Http\Requests\episodes;

use Illuminate\Foundation\Http\FormRequest;

class StoreVideoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // أو تحط logic للـ authorization
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'episode_number' => 'required|integer',
            'description' => 'nullable|string',
            'video' => 'required|file|mimes:mp4,mov,avi,wmv|max:1024000',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'order' => 'nullable|integer',
            
            // المقدم - إما ID موجود أو بيانات جديدة
            'presenter_id' => 'required_without:presenter.name|exists:presenters,id',
            'presenter.name' => 'required_without:presenter_id|string|max:255',
            'presenter.title' => 'required_without:presenter_id|string|max:255',
            'presenter.bio' => 'nullable|string',
            'presenter.image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            
            // الضيوف الموجودين
            'existing_guests' => 'nullable|array',
            'existing_guests.*' => 'exists:presenters,id',
            
            // الضيوف الجدد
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
            'category_id.required' => 'القسم مطلوب',
            'category_id.exists' => 'القسم غير موجود',
            'title.required' => 'عنوان الفيديو مطلوب',
            'episode_number.required' => 'رقم الحلقة مطلوب',
            'video.required' => 'ملف الفيديو مطلوب',
            'video.mimes' => 'صيغة الفيديو غير مدعومة',
            'video.max' => 'حجم الفيديو كبير جداً (الحد الأقصى 1 جيجا)',
            'presenter_id.required_without' => 'يجب اختيار مقدم أو إدخال بيانات مقدم جديد',
            'presenter.name.required_without' => 'اسم المقدم مطلوب',
            'presenter.title.required_without' => 'مسمى المقدم مطلوب',
        ];
    }
}