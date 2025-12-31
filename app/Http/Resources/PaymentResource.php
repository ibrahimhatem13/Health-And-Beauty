<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'transaction_id' => $this->transaction_id,
            'card_last_four' => $this->card_last_four,
            'status' => $this->status,
            'paid_at' => $this->paid_at?->format('d M, Y h:i A'),
        ];
    }
}