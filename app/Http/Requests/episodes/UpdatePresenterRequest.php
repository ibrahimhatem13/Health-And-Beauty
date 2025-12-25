<?php

namespace App\Http\Requests\episodes;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePresenterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'title' => 'sometimes|string|max:255',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ];
    }
}