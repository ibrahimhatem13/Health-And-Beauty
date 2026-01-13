<?php

namespace App\Http\Resources\FitnessCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FitnessPlanWeekExerciseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'plan_week_id' => $this->plan_week_id,
            'day_number' => $this->day_number,
            'order' => $this->order,
            'exercise' => new FitnessExerciseResource($this->whenLoaded('exercise')),
            'plan_week' => [
                'id' => $this->whenLoaded('planWeek', fn() => $this->planWeek->id),
                'week_number' => $this->whenLoaded('planWeek', fn() => $this->planWeek->week_number),
                'title' => $this->whenLoaded('planWeek', fn() => $this->planWeek->title),
            ],
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}