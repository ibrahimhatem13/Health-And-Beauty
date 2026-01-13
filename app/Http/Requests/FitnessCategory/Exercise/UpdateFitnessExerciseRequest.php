<?php

namespace App\Http\Requests\FitnessCategory\Exercise;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFitnessExerciseRequest extends FormRequest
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
            'video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:102400',
            'duration' => 'sometimes|integer|min:1',
            'sets' => 'sometimes|integer|min:1',
            'reps' => 'nullable|integer|min:1',
            'level' => 'sometimes|in:beginner,intermediate,advanced',
            'category_id' => 'sometimes|exists:fitness_exercise_categories,id',
            'calories_burned' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }
}