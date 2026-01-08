<?php

namespace App\Http\Resources\FashionAndEleganceCategory;

use App\Http\Resources\RatingResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FashionBrandResource extends JsonResource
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
            'products' => FashionProductResource::collection($this->whenLoaded('products')),
            'ratings_count' => $this->whenCounted('ratings'),
            'ratings' => RatingResource::collection($this->whenLoaded('ratings')),
        ];
    }
}