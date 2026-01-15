<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymobService
{
    protected $apiKey;
    protected $baseUrl;
    protected $iframeUrl;
    protected $hmacSecret;
    protected $currency;

    public function __construct()
    {
        $this->apiKey = config('paymob.api_key');
        $this->baseUrl = config('paymob.urls.base');
        $this->iframeUrl = config('paymob.urls.iframe');
        $this->hmacSecret = config('paymob.hmac_secret');
        $this->currency = config('paymob.currency');
    }

    /**
     * Step 1: Authentication Request
     */
    public function authenticate()
    {
        try {
            $response = Http::post("{$this->baseUrl}/auth/tokens", [
                'api_key' => $this->apiKey,
            ]);

            if ($response->successful()) {
                return $response->json()['token'];
            }

            Log::error('Paymob Authentication Failed', ['response' => $response->json()]);
            return null;
        } catch (\Exception $e) {
            Log::error('Paymob Authentication Exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Step 2: Order Registration API
     */
    public function createOrder($authToken, $amount, $orderId)
    {
        try {
            $amountCents = $amount * 100;

            $response = Http::post("{$this->baseUrl}/ecommerce/orders", [
                'auth_token' => $authToken,
                'delivery_needed' => false,
                'amount_cents' => $amountCents,
                'currency' => $this->currency,
                'merchant_order_id' => $orderId,
            ]);

            if ($response->successful()) {
                return $response->json()['id'];
            }

            Log::error('Paymob Order Creation Failed', ['response' => $response->json()]);
            return null;
        } catch (\Exception $e) {
            Log::error('Paymob Order Creation Exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Step 3: Payment Key Request
     */
    public function getPaymentKey($authToken, $orderId, $amount, $billingData, $integrationType = 'card')
    {
        try {
            $amountCents = $amount * 100;
            $integrationId = config("paymob.integrations.{$integrationType}");

            $response = Http::post("{$this->baseUrl}/acceptance/payment_keys", [
                'auth_token' => $authToken,
                'amount_cents' => $amountCents,
                'expiration' => 3600,
                'order_id' => $orderId,
                'billing_data' => $billingData,
                'currency' => $this->currency,
                'integration_id' => $integrationId,
            ]);

            if ($response->successful()) {
                return $response->json()['token'];
            }

            Log::error('Paymob Payment Key Failed', ['response' => $response->json()]);
            return null;
        } catch (\Exception $e) {
            Log::error('Paymob Payment Key Exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * إنشاء Payment URL كامل
     */
    public function createPaymentUrl($appointment, $paymentMethod = 'card')
    {
        $authToken = $this->authenticate();
        if (!$authToken) {
            return null;
        }

        $paymobOrderId = $this->createOrder(
            $authToken,
            $appointment->total_amount,
            $appointment->id
        );
        if (!$paymobOrderId) {
            return null;
        }

        $user = $appointment->user;
        $billingData = [
            'apartment' => 'NA',
            'email' => $user->email ?? 'user@example.com',
            'floor' => 'NA',
            'first_name' => $user->name ?? 'User',
            'street' => 'NA',
            'building' => 'NA',
            'phone_number' => $user->phone ?? '01000000000',
            'shipping_method' => 'NA',
            'postal_code' => 'NA',
            'city' => 'NA',
            'country' => 'EG',
            'last_name' => 'User',
            'state' => 'NA',
        ];

        $paymentKey = $this->getPaymentKey(
            $authToken,
            $paymobOrderId,
            $appointment->total_amount,
            $billingData,
            $paymentMethod
        );

        if (!$paymentKey) {
            return null;
        }

        $iframeId = config('paymob.iframe_id');
        return [
            'payment_url' => "{$this->iframeUrl}/{$iframeId}?payment_token={$paymentKey}",
            'payment_key' => $paymentKey,
            'paymob_order_id' => $paymobOrderId,
        ];
    }

    /**
     * التحقق من صحة Callback - الطريقة الصحيحة
     */
    public function verifyCallback($data)
    {
        // Paymob بيبعت البيانات بطريقتين:
        // 1. Query String Format (GET params)
        // 2. JSON Format (POST body with 'obj' key)

        // نتحقق من النوع ونستخرج البيانات
        if (isset($data['obj'])) {
            // JSON Format
            $obj = $data['obj'];
            $hmacFromPaymob = $data['hmac'] ?? '';
        } else {
            // Query String Format
            $obj = $data;
            $hmacFromPaymob = $data['hmac'] ?? '';
        }

        // حساب HMAC
        $hmacCalculated = $this->calculateHMAC($obj);

        Log::info('HMAC Verification', [
            'calculated' => $hmacCalculated,
            'received' => $hmacFromPaymob,
            'match' => $hmacCalculated === $hmacFromPaymob
        ]);

        return $hmacCalculated === $hmacFromPaymob;
    }

    /**
     * حساب HMAC - الطريقة الصحيحة حسب Paymob Documentation
     */
    protected function calculateHMAC($data)
    {
        // Paymob HMAC String Format:
        // الترتيب مهم جداً ويجب أن يكون بالضبط كما هو موضح

        // تحويل Boolean إلى String
        $getString = function ($value) {
            if (is_bool($value)) {
                return $value ? 'true' : 'false';
            }
            if (is_array($value)) {
                return '';
            }
            return (string) $value;
        };

        // بناء String حسب Paymob Documentation
        $string =
            $getString($data['amount_cents']) .
            $getString($data['created_at']) .
            $getString($data['currency']) .
            $getString($data['error_occured']) .
            $getString($data['has_parent_transaction']) .
            $getString($data['id']) .
            $getString($data['integration_id']) .
            $getString($data['is_3d_secure']) .
            $getString($data['is_auth']) .
            $getString($data['is_capture']) .
            $getString($data['is_refunded']) .
            $getString($data['is_standalone_payment']) .
            $getString($data['is_voided']) .
            (isset($data['order']['id']) ? $getString($data['order']['id']) : $getString($data['order'])) .
            $getString($data['owner']) .
            $getString($data['pending']) .
            $getString($data['source_data']['pan'] ?? $data['source_data_pan'] ?? '') .
            $getString($data['source_data']['sub_type'] ?? $data['source_data_sub_type'] ?? '') .
            $getString($data['source_data']['type'] ?? $data['source_data_type'] ?? '') .
            $getString($data['success']);

        Log::info('HMAC String', ['string' => $string]);
        
        return hash_hmac('sha512', $string, $this->hmacSecret);
    }
}
