<?php

namespace App\Http\Resources\FitnessCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FitnessPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'duration_weeks' => $this->duration_weeks,
            'type' => $this->type,
            'level' => $this->level,
            'success_rate' => $this->success_rate,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'goals' => $this->goals,
            'weeks' => FitnessPlanWeekResource::collection($this->whenLoaded('weeks')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}