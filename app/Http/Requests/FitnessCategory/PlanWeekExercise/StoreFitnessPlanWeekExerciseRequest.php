<?php

namespace App\Http\Requests\FitnessCategory\PlanWeekExercise;

use Illuminate\Foundation\Http\FormRequest;

class StoreFitnessPlanWeekExerciseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plan_week_id' => 'required|exists:fitness_plan_weeks,id',
            'exercise_id' => 'required|exists:fitness_exercises,id',
            'day_number' => 'required|integer|min:1|max:7',
            'order' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'plan_week_id.required' => 'Plan week is required',
            'plan_week_id.exists' => 'Plan week does not exist',
            'exercise_id.required' => 'Exercise is required',
            'exercise_id.exists' => 'Exercise does not exist',
            'day_number.required' => 'Day number is required',
            'day_number.min' => 'Day number must be at least 1',
            'day_number.max' => 'Day number cannot exceed 7',
            'order.required' => 'Order is required',
            'order.min' => 'Order must be at least 1',
        ];
    }
}