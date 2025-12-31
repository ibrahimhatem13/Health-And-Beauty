<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProcessPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'appointment_id' => 'required|exists:appointments,id',
            'payment_method' => 'required|in:card,cash,apple_pay',
            'card_number' => 'required_if:payment_method,card|string',
            'card_holder' => 'required_if:payment_method,card|string',
            'expiry_date' => 'required_if:payment_method,card|string',
            'cvv' => 'required_if:payment_method,card|string|min:3|max:4',
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'يجب اختيار طريقة الدفع',
            'card_number.required_if' => 'رقم البطاقة مطلوب',
            'cvv.required_if' => 'رمز التحقق مطلوب',
        ];
    }
}