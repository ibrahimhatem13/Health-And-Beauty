<?php

namespace App\Http\Resources\BeautyAndCareCategory;

use App\Http\Resources\RatingResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BrandResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'logo' => asset('storage/' . $this->logo),
            'country' => $this->country,
            'rating' => (float) $this->rating,
            'is_active' => $this->is_active,
            'products_count' => $this->whenCounted('products'),
            'products' => BeautyProductResource::collection($this->whenLoaded('products')),
            'ratings_count' => $this->whenCounted('ratings'),
            'ratings' => RatingResource::collection($this->whenLoaded('ratings')),
        ];
    }
}