<?php

namespace App\Http\Requests\FitnessCategory\Club;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFitnessClubRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'location' => 'sometimes|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
            'description' => 'sometimes|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'subscribers_count' => 'nullable|integer|min:0',
            'trainers_count' => 'nullable|integer|min:0',
            'experience_years' => 'nullable|integer|min:0',
        ];
    }
}