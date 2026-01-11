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
            'day_number' => $this->day_number,
            'order' => $this->order,
            'exercise' => new FitnessExerciseResource($this->whenLoaded('exercise')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}