<?php

namespace App\Http\Resources\FitnessCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FitnessPlanWeekResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'week_number' => $this->week_number,
            'title' => $this->title,
            'description' => $this->description,
            'exercises' => FitnessPlanWeekExerciseResource::collection($this->whenLoaded('exercises')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}