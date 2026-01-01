<?php

namespace App\Http\Resources\GeneralHeathCategory;

use App\Http\Resources\Home\CityResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HospitalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $userId = $request->user()?->id;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'address' => $this->address,
            'phone' => $this->phone,
            'rating' => $this->rating,
            'price_range' => $this->price_range,
            'city' => new CityResource($this->whenLoaded('city')),
            'specialty' => new SpecialtyResource($this->whenLoaded('specialty')),
            // الإحصائيات المحسوبة تلقائياً
            'statistics' => [
                'patients_count' => $this->patients_count,
                'specialists_count' => $this->specialists_count,
                'experience_years' => $this->experience_years,
            ],
            'is_favorite' => $userId ? $this->isFavoritedBy($userId) : false,
            'location' => [
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
            ],
        ];
    }
}