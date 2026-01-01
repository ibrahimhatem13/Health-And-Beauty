<?php

namespace App\Http\Resources\GeneralHeathCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'title' => $this->title,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'rating' => $this->rating,
            'bio' => $this->when($request->routeIs('*.show'), $this->bio),
            // 'consultation_fee' => $this->consultation_fee,
            'hospital' => new HospitalResource($this->whenLoaded('hospital')),
            'specialty' => new SpecialtyResource($this->whenLoaded('specialty')),
        ];
    }
}