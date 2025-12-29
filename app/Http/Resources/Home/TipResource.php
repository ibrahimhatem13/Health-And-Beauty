<?php

namespace App\Http\Resources\Home;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TipResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'author' => [
                'name' => $this->author->name,
                'title' => $this->author->title,
                'image' => $this->author->image ? asset('storage/' . $this->author->image) : null,
            ],
            'published_at' => $this->published_at?->format('d F Y'),
        ];
    }
}