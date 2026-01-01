<?php

namespace App\Http\Resources\GeneralHeathCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RatingHospitalAndDoctorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => [
                'id' => $this->user->id,
                'username' => $this->user->username,
            ],
            'rating' => $this->rating,
            'comment' => $this->comment,
            'ratable_type' => class_basename($this->ratable_type),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'created_at_human' => $this->created_at->diffForHumans(),
        ];
    }
}