<?php

namespace App\Http\Resources\FitnessCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FitnessUserPlanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'start_date' => $this->start_date->format('Y-m-d'),
            'status' => $this->status,
            'current_week' => $this->current_week,
            'plan' => new FitnessPlanResource($this->whenLoaded('plan')),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
