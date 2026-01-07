<?php

namespace App\Http\Requests\FashionAndEleganceCategory\ShortVideo;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFashionShortVideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'nullable|string|max:255',
            'video' => 'nullable|file|mimes:mp4,mov,avi|max:102400',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];
    }
}