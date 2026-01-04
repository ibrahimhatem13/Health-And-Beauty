<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymobService
{
    private string $apiKey;
    private string $baseUrl = 'https://accept.paymob.com/api';

    public function __construct()
    {
        $this->apiKey = config('services.paymob.api_key');
    }

    /**
     * الخطوة 1: الحصول على Authentication Token
     */
    public function authenticate(): ?string
    {
        try {
            $response = Http::timeout(30)->post("{$this->baseUrl}/auth/tokens", [
                'api_key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                $token = $response->json('token');
                Log::info('Paymob Auth Success', ['token' => substr($token, 0, 20) . '...']);
                return $token;
            }

            Log::error('Paymob Auth Failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Paymob Auth Exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * الخطوة 2: إنشاء Order
     */
    public function createOrder(string $authToken, float $amount, array $items = []): ?int
    {
        try {
            $response = Http::timeout(30)->post("{$this->baseUrl}/ecommerce/orders", [
                'auth_token' => $authToken,
                'delivery_needed' => false,
                'amount_cents' => $amount * 100, // تحويل للقروش
                'currency' => config('services.paymob.currency', 'EGP'),
                'items' => $items,
            ]);

            if ($response->successful()) {
                $orderId = $response->json('id');
                Log::info('Paymob Order Created', ['order_id' => $orderId]);
                return $orderId;
            }

            Log::error('Paymob Order Failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Paymob Order Exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * الخطوة 3: الحصول على Payment Key
     */
    public function getPaymentKey(
        string $authToken,
        int $orderId,
        float $amount,
        array $billingData
    ): ?string {
        try {
            $response = Http::timeout(30)->post("{$this->baseUrl}/acceptance/payment_keys", [
                'auth_token' => $authToken,
                'amount_cents' => $amount * 100,
                'expiration' => 3600, // ساعة واحدة
                'order_id' => $orderId,
                'billing_data' => $billingData,
                'currency' => config('services.paymob.currency', 'EGP'),
                'integration_id' => config('services.paymob.integration_id_card'),
            ]);

            if ($response->successful()) {
                $paymentKey = $response->json('token');
                Log::info('Paymob Payment Key Generated', ['key' => substr($paymentKey, 0, 20) . '...']);
                return $paymentKey;
            }

            Log::error('Paymob Payment Key Failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error('Paymob Payment Key Exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * التحقق من صحة Callback من Paymob
     */
    public function verifyCallback(array $data): bool
    {
        $hmac = $data['hmac'] ?? '';
        unset($data['hmac']);

        // ترتيب الـ keys أبجدياً
        ksort($data);

        $string = '';
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                ksort($value);
                $string .= implode('', $value);
            } else {
                $string .= $value;
            }
        }

        $calculatedHmac = hash_hmac('sha512', $string, config('services.paymob.hmac_secret'));

        return $calculatedHmac === $hmac;
    }

    /**
     * بناء رابط الدفع الكامل
     */
    public function buildPaymentUrl(string $paymentKey): string
    {
        return "https://accept.paymob.com/api/acceptance/iframes/" .
            config('services.paymob.iframe_id') .
            "?payment_token={$paymentKey}";
    }
}
