<?php

namespace App\Http\Resources\FitnessCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FitnessMealCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'icon' => $this->icon ? asset('storage/' . $this->icon) : null,
            'meals_count' => $this->when(
                $this->relationLoaded('meals'),
                fn() => $this->meals->count()
            ),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}