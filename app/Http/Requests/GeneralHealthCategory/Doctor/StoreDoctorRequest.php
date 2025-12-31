<?php

namespace App\Http\Requests\GeneralHealthCategory\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorRequest extends FormRequest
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
            'hospital_id' => 'required|exists:hospitals,id',
            'specialty_id' => 'required|exists:specialties,id',
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:100',
            'bio' => 'nullable|string|max:1000',
            'rating' => 'nullable|numeric|min:0|max:5',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}
