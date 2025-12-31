<?php

namespace App\Http\Requests\GeneralHealthCategory\Specialty;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSpecialtyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => 'sometimes|string|max:255',
            'image'      => 'sometimes|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'type'       => 'sometimes|nullable|string|max:100',
            'is_active'  => 'sometimes|boolean',
            'order'      => 'sometimes|integer|min:0',
        ];
    }
}
