<?php

namespace App\Http\Resources\FitnessCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FitnessUserExerciseLogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'completed_at' => $this->completed_at->format('Y-m-d H:i:s'),
            'duration' => $this->duration,
            'notes' => $this->notes,
            'exercise' => new FitnessExerciseResource($this->whenLoaded('exercise')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
