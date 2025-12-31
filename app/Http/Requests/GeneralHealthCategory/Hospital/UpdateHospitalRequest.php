<?php

namespace App\Http\Requests\GeneralHealthCategory\Hospital;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHospitalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'specialty_id' => 'sometimes|exists:specialties,id',
            'city_id' => 'sometimes|exists:cities,id',
            'name' => 'sometimes|string|max:255',
            'type' => 'sometimes|in:hospital,clinic',
            'description' => 'nullable|string|max:2000',
            'address' => 'sometimes|string|max:500',
            'phone' => 'sometimes|string|max:20',
            'rating' => 'nullable|numeric|min:0|max:5',
            'price_range' => 'nullable|in:$,$$,$$$',
            'patients_count' => 'nullable|integer|min:0',
            'specialists_count' => 'nullable|integer|min:0',
            'experience_years' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}
