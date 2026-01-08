<?php

namespace App\Http\Requests\FashionAndEleganceCategory\Brand;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFashionBrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('brand');
        
        return [
            'name_ar' => 'sometimes|required|string|max:255',
            'name_en' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:brands,slug,' . $id,
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'country_ar' => 'nullable|string|max:255',
            'country_en' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'website' => 'nullable|url',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ];
    }
}