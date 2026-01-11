<?php

namespace App\Http\Requests\FitnessCategory\PlanWeek;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFitnessPlanWeekRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_id' => 'sometimes|exists:fitness_plans,id',
            'week_number' => 'sometimes|integer|min:1',
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ];
    }
}