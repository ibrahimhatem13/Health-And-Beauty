<?php

namespace App\Http\Requests\FitnessCategory\ExerciseCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFitnessExerciseCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('fitness_exercise_categories', 'name')->ignore($this->route('exercise_category'))
            ],
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
        ];
    }
}