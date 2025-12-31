<?php

namespace App\Http\Resources\GeneralHeathCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorScheduleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'date'         => $this->date->format('Y-m-d'),
            'time'         => $this->time,
            'is_available' => $this->is_available,

            // يوضح لو الموعد محجوز ولا متاح
            'status' => $this->appointment ? 'booked' : 'available',

            // معلومات بسيطة عن الدكتور (لو محمّل بعلاقة doctor)
            'doctor' => $this->whenLoaded('doctor', function () {
                return [
                    'id'   => $this->doctor->id,
                    'name' => $this->doctor->name,
                ];
            }),
        ];
    }
}

