<?php

namespace App\Http\Requests\FitnessCategory\PlanWeek;

use Illuminate\Foundation\Http\FormRequest;

class StoreFitnessPlanWeekRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_id' => 'required|exists:fitness_plans,id',
            'week_number' => 'required|integer|min:1',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];
    }
}