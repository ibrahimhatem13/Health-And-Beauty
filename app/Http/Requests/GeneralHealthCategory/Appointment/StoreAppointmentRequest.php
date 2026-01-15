<?php

namespace App\Http\Requests\GeneralHealthCategory\Appointment;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hospital_id' => 'required|exists:hospitals,id',
            'specialty_id' => 'required|exists:specialties,id',
            'doctor_id' => 'required|exists:doctors,id',
            'doctor_schedule_id' => 'required|exists:doctor_schedules,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'required|in:card,cash,apple_pay',
        ];
    }

    public function messages(): array
    {
        return [
            'hospital_id.required' => 'يجب اختيار المستشفى',
            'specialty_id.required' => 'يجب اختيار التخصص',
            'doctor_id.required' => 'يجب اختيار الدكتور',
            'appointment_date.after_or_equal' => 'يجب اختيار تاريخ في المستقبل',
        ];
    }
}