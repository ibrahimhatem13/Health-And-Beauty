<?php

namespace App\Http\Requests\GeneralHealthCategory\Appointment;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'doctor_id' => 'sometimes|exists:doctors,id',
            'specialty_id' => 'sometimes|exists:specialties,id',
            'appointment_date' => 'sometimes|date|after_or_equal:today',
            'appointment_time' => 'sometimes|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'doctor_id.exists' => 'الدكتور غير موجود',
            'appointment_date.after_or_equal' => 'يجب أن يكون التاريخ اليوم أو في المستقبل',
            'appointment_time.date_format' => 'صيغة الوقت غير صحيحة',
        ];
    }
}
