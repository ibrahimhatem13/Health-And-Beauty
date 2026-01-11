<?php

namespace App\Http\Resources\FitnessCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FitnessExerciseCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'icon' => $this->icon ? asset('storage/' . $this->icon) : null,
            'exercises_count' => $this->when(
                $this->relationLoaded('exercises'),
                fn() => $this->exercises->count()
            ),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}