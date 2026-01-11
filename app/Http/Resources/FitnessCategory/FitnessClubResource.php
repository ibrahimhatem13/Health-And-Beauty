<?php

namespace App\Http\Resources\FitnessCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FitnessClubResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'location' => $this->location,
            'rating' => $this->rating,
            'description' => $this->description,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'subscribers_count' => $this->subscribers_count,
            'trainers_count' => $this->trainers_count,
            'experience_years' => $this->experience_years,
            'is_favorited' => $this->when(
                auth()->check(),
                fn() => $this->favoritedByUsers()->where('user_id', auth()->id())->exists()
            ),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}