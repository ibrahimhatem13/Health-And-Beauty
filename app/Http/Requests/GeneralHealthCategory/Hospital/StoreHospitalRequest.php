<?php

namespace App\Http\Requests\GeneralHealthCategory\Hospital;

use Illuminate\Foundation\Http\FormRequest;

class StoreHospitalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'specialty_id' => 'required|exists:specialties,id',
            'city_id' => 'required|exists:cities,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:hospital,clinic',
            'description' => 'nullable|string|max:2000',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'rating' => 'nullable|numeric|min:0|max:5',
            'price_range' => 'nullable|in:$,$$,$$$',
            'patients_count' => 'nullable|integer|min:0',
            'specialists_count' => 'nullable|integer|min:0',
            'experience_years' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}
