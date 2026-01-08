<?php

namespace App\Http\Resources\FashionAndEleganceCategory;

use App\Http\Resources\RatingResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FashionProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => (float) $this->price,
            'discount_price' => $this->discount_price ? (float) $this->discount_price : null,
            'discount_percentage' => $this->discount_percentage,
            'final_price' => (float) $this->final_price,
            'has_discount' => $this->has_discount,
            'rating' => (float) $this->rating,
            'reviews_count' => $this->reviews_count,
            'is_new' => $this->is_new,
            'is_active' => $this->is_active,
            'brand' => new FashionBrandResource($this->whenLoaded('brand')),
            'subcategory' => new FashionSubcategoryResource($this->whenLoaded('subcategory')),
            'images' => FashionProductImageResource::collection($this->whenLoaded('images')),
            'primary_image' => new FashionProductImageResource($this->whenLoaded('primaryImage')),
            'ratings' => RatingResource::collection($this->whenLoaded('ratings')),
            'user_rating' => $this->when(
                auth()->check() && $this->relationLoaded('ratings'),
                function() {
                    $userRating = $this->ratings->where('user_id', auth()->id())->first();
                    return $userRating ? new RatingResource($userRating) : null;
                }
            ),
        ];
    }
}