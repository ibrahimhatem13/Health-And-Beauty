<?php

namespace App\Http\Resources\GeneralHeathCategory;

use App\Http\Resources\PaymentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'appointment_date' => $this->appointment_date->format('d M, Y'),
            'appointment_time' => $this->appointment_time,
            'status' => $this->status,
            'notes' => $this->notes,
            'hospital' => new HospitalResource($this->whenLoaded('hospital')),
            'doctor' => new DoctorResource($this->whenLoaded('doctor')),
            'specialty' => new SpecialtyResource($this->whenLoaded('specialty')),
            'pricing' => [
                'consultation_fee' => $this->consultation_fee,
                'service_fee' => $this->service_fee,
                'app_fee' => $this->app_fee,
                'total_amount' => $this->total_amount,
            ],
            'payment' => new PaymentResource($this->whenLoaded('payment')),
            'created_at' => $this->created_at->diffForHumans(),
        ];
    }
}