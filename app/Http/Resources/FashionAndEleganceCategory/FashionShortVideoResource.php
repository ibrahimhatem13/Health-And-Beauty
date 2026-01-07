<?php

namespace App\Http\Resources\FashionAndEleganceCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FashionShortVideoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'thumbnail' => $this->thumbnail ? asset('storage/' . $this->thumbnail) : null,
            'video_url' => $this->video_url ? asset('storage/' . $this->video_url) : null,
            'duration' => $this->duration,
            'views_count' => $this->views_count,
            'reactions_count' => $this->reactions_count,
            'comments_count' => $this->comments_count,
        ];
    }
}