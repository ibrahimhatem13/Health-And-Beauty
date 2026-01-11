<?php

namespace App\Http\Resources\FitnessCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FitnessMealResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'prep_time' => $this->prep_time,
            'calories' => $this->calories,
            'serving_size' => $this->serving_size,
            'protein' => $this->protein,
            'carbs' => $this->carbs,
            'sugar' => $this->sugar,
            'magnesium' => $this->magnesium,
            'tags' => $this->tags,
            'category' => new FitnessMealCategoryResource($this->whenLoaded('category')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}