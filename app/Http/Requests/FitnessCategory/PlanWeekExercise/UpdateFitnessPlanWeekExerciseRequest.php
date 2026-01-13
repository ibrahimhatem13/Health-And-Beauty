<?php

namespace App\Http\Requests\FitnessCategory\PlanWeekExercise;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFitnessPlanWeekExerciseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_week_id' => 'sometimes|exists:fitness_plan_weeks,id',
            'exercise_id' => 'sometimes|exists:fitness_exercises,id',
            'day_number' => 'sometimes|integer|min:1|max:7',
            'order' => 'sometimes|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'plan_week_id.exists' => 'Plan week does not exist',
            'exercise_id.exists' => 'Exercise does not exist',
            'day_number.min' => 'Day number must be at least 1',
            'day_number.max' => 'Day number cannot exceed 7',
            'order.min' => 'Order must be at least 1',
        ];
    }
}