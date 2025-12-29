<?php

namespace App\Http\Resources\Episodes;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PresenterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'title' => $this->title,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'bio' => $this->when($request->routeIs('videos.show'), $this->bio), // Bio بس في صفحة التفاصيل
        ];
    }
}