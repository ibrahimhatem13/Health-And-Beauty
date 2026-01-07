<?php

namespace App\Http\Resources\FashionAndEleganceCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FashionBannerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'discount_percentage' => $this->discount_percentage,
            'button_text' => $this->button_text,
            'button_link' => $this->button_link,
            'order' => $this->order,
        ];
    }
}