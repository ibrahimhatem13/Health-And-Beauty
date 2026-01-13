<?php

namespace App\Http\Requests\FitnessCategory\Exercise;

use Illuminate\Foundation\Http\FormRequest;

class StoreFitnessExerciseRequest extends FormRequest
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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_path' => 'required|file|mimes:mp4,mov,avi,wmv|max:102400',
            'duration' => 'nullable|integer|min:1',
            'sets' => 'required|integer|min:1',
            'reps' => 'nullable|integer|min:1',
            'level' => 'required|in:beginner,intermediate,advanced',
            'category_id' => 'required|exists:fitness_exercise_categories,id',
            'calories_burned' => 'nullable|integer|min:0',
        ];
    }
}