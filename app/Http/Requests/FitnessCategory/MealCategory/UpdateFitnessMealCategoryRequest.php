<?php

namespace App\Http\Requests\FitnessCategory\MealCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFitnessMealCategoryRequest extends FormRequest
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
                Rule::unique('fitness_meal_categories', 'name')->ignore($this->route('meal_category'))
            ],
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
        ];
    }
}