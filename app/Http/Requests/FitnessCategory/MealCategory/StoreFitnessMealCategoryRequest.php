<?php

namespace App\Http\Requests\FitnessCategory\MealCategory;

use Illuminate\Foundation\Http\FormRequest;

class StoreFitnessMealCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:fitness_meal_categories,name',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
        ];
    }
}