<?php

namespace App\Http\Requests\FitnessCategory\Meal;

use Illuminate\Foundation\Http\FormRequest;

class StoreFitnessMealRequest extends FormRequest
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
            'prep_time' => 'required|integer|min:1',
            'calories' => 'required|numeric|min:0',
            'serving_size' => 'required|numeric|min:0',
            'protein' => 'required|numeric|min:0',
            'carbs' => 'required|numeric|min:0',
            'sugar' => 'required|numeric|min:0',
            'magnesium' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:fitness_meal_categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'string',
        ];
    }
}