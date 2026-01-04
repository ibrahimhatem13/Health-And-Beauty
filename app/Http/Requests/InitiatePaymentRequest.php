<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InitiatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'appointment_id' => 'required|exists:appointments,id',
            'payment_method' => 'required|in:card,wallet,cash',
        ];
    }

    public function messages(): array
    {
        return [
            'appointment_id.required' => 'رقم الحجز مطلوب',
            'appointment_id.exists' => 'الحجز غير موجود',
            'payment_method.required' => 'طريقة الدفع مطلوبة',
            'payment_method.in' => 'طريقة الدفع غير صحيحة',
        ];
    }
}