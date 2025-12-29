<?php

namespace App\Http\Requests\Home\Tip;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'author_id' => 'nullable|exists:presenters,id',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ];
    }
}