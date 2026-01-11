<?php

namespace App\Http\Requests\FitnessCategory\Plan;

use Illuminate\Foundation\Http\FormRequest;

class StoreFitnessPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration_weeks' => 'required|integer|min:1',
            'type' => 'required|in:cardio,strength,mixed',
            'level' => 'required|in:beginner,intermediate,advanced',
            'success_rate' => 'nullable|numeric|min:0|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'goals' => 'nullable|array',
            'goals.*' => 'string',
        ];
    }
}