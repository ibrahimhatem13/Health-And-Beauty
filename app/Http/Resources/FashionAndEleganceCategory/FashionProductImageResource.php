<?php

namespace App\Http\Resources\FashionAndEleganceCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FashionProductImageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'image_url' => asset('storage/' . $this->image_path),
            'is_primary' => $this->is_primary,
            'order' => $this->order,
        ];
    }
}