<?php

namespace App\Http\Requests\GeneralHealthCategory\Specialty;

use Illuminate\Foundation\Http\FormRequest;

class StoreSpecialtyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'image'      => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:2048',
            'type'       => 'nullable|string|max:100',
            'is_active'  => 'nullable|boolean',
            'order'      => 'nullable|integer|min:0',
        ];
    }
}
