<?php

namespace App\Http\Requests\FitnessCategory\Plan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFitnessPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'duration_weeks' => 'sometimes|integer|min:1',
            'type' => 'sometimes|in:cardio,strength,mixed',
            'level' => 'sometimes|in:beginner,intermediate,advanced',
            'success_rate' => 'nullable|numeric|min:0|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'goals' => 'nullable|array',
            'goals.*' => 'string',
        ];
    }
}