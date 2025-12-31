<?php

namespace App\Http\Requests\GeneralHealthCategory\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hospital_id' => 'sometimes|exists:hospitals,id',
            'specialty_id' => 'sometimes|exists:specialties,id',
            'name' => 'sometimes|string|max:255',
            'title' => 'sometimes|string|max:100',
            'bio' => 'nullable|string|max:1000',
            'rating' => 'nullable|numeric|min:0|max:5',
            'price' => 'sometimes|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}
