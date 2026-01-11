<?php

namespace App\Http\Requests\FitnessCategory\Meal;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFitnessMealRequest extends FormRequest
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
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'prep_time' => 'sometimes|integer|min:1',
            'calories' => 'sometimes|numeric|min:0',
            'serving_size' => 'sometimes|numeric|min:0',
            'protein' => 'sometimes|numeric|min:0',
            'carbs' => 'sometimes|numeric|min:0',
            'sugar' => 'sometimes|numeric|min:0',
            'magnesium' => 'nullable|numeric|min:0',
            'category_id' => 'sometimes|exists:fitness_meal_categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'string',
        ];
    }
}