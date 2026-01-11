<?php

namespace App\Http\Requests\FitnessCategory\ExerciseCategory;

use Illuminate\Foundation\Http\FormRequest;

class StoreFitnessExerciseCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:fitness_exercise_categories,name',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
        ];
    }
}