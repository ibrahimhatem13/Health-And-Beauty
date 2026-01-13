<?php

namespace App\Http\Resources\FitnessCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FitnessExerciseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'video' => $this->video ? asset('storage/' . $this->video) : null,
            'video_duration' => $this->video_duration,
            'duration' => $this->duration,
            'sets' => $this->sets,
            'reps' => $this->reps,
            'level' => $this->level,
            'calories_burned' => $this->calories_burned,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'category' => new FitnessExerciseCategoryResource($this->whenLoaded('category')),
            'is_viewed' => $this->when(
                auth()->check(),
                fn() => $this->videoViews()->where('user_id', auth()->id())->where('is_completed', true)->exists()
            ),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
