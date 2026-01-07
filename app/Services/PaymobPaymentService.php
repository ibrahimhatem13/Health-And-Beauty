<?php

namespace App\Services;

use App\Interfaces\PaymentGatewayInterface;
use App\Models\GeneralHealthCategory\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PaymobPaymentService extends BasePaymentService implements PaymentGatewayInterface
{
    protected $api_key;
    protected $integrations_id;

    public function __construct()
    {
        $this->base_url = env("PAYMOB_BASE_URL", "https://accept.paymob.com");
        $this->api_key = env("PAYMOB_API_KEY");
        $this->header = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        // Integration IDs من Paymob Dashboard
        $this->integrations_id = [
            (int)env("PAYMOB_INTEGRATION_ID_CARD"),
            (int)env("PAYMOB_INTEGRATION_ID_WALLET", 0),
        ];
    }

    /**
     * توليد Token للوصول للـ API
     */
    protected function generateToken()
    {
        $response = $this->buildRequest('POST', '/api/auth/tokens', ['api_key' => $this->api_key]);
        return $response->getData(true)['data']['token'];
    }

    /**
     * إرسال طلب الدفع
     */
    public function sendPayment(Request $request): array
    {
        // التحقق من البيانات
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
        ]);

        $userId = $request->user()->id;
        $appointment = Appointment::where('user_id', $userId)
            ->with(['user', 'hospital', 'doctor'])
            ->findOrFail($request->appointment_id);

        // التحقق من عدم الدفع مسبقاً
        if ($appointment->payment && $appointment->payment->status === 'completed') {
            return [
                'success' => false,
                'message' => 'تم دفع هذا الحجز بالفعل',
            ];
        }

        // توليد Token
        $this->header['Authorization'] = 'Bearer ' . $this->generateToken();

        // تجهيز البيانات
        $paymentData = [
            'api_source' => 'INVOICE',
            'integrations' => $this->integrations_id,
            'amount_cents' => $appointment->total_amount * 100, // تحويل للقروش
            'currency' => 'EGP',
            'items' => [
                [
                    'name' => "حجز في {$appointment->hospital->name}",
                    'amount_cents' => $appointment->total_amount * 100,
                    'description' => "موعد مع د. {$appointment->doctor->name}",
                    'quantity' => 1,
                ]
            ],
            'billing_data' => [
                'first_name' => $appointment->user->name,
                'last_name' => '',
                'email' => $appointment->user->email,
                'phone_number' => $appointment->user->phone,
                'apartment' => 'NA',
                'floor' => 'NA',
                'street' => 'NA',
                'building' => 'NA',
                'shipping_method' => 'NA',
                'postal_code' => 'NA',
                'city' => $appointment->user->city->name ?? 'Cairo',
                'country' => 'EG',
                'state' => 'NA',
            ],
        ];

        // إرسال الطلب
        $response = $this->buildRequest('POST', '/api/ecommerce/orders', $paymentData);

        // معالجة الاستجابة
        if ($response->getData(true)['success']) {
            $paymobOrderId = $response->getData(true)['data']['id'];

            // إنشاء سجل الدفع
            Payment::create([
                'appointment_id' => $appointment->id,
                'user_id' => $userId,
                'amount' => $appointment->total_amount,
                'payment_method' => 'card',
                'transaction_id' => "ORDER-{$paymobOrderId}",
                'status' => 'pending',
                'paymob_order_id' => $paymobOrderId,
            ]);

            return [
                'success' => true,
                'url' => $response->getData(true)['data']['url'],
                'message' => 'تم إنشاء رابط الدفع بنجاح',
            ];
        }

        return [
            'success' => false,
            'message' => 'فشل إنشاء رابط الدفع',
        ];
    }

    /**
     * Callback من Paymob بعد إتمام الدفع
     */
    public function callBack(Request $request): bool
    {
        $response = $request->all();
        
        // Fallback — لو فاضي جرّب JSON يدويًا
        if (empty($response)) {
            $raw = $request->getContent();
            $decoded = json_decode($raw, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $response = $decoded;
            }
        }
        // حفظ الاستجابة الكاملة
        Storage::put('paymob_response_' . time() . '.json', json_encode($response, JSON_PRETTY_PRINT));

        // Log كل البيانات
        Log::info('Paymob Callback - Full Data', [
            'method' => $request->method(),
            'content_type' => $request->header('Content-Type'),
            'all_data' => $response,
            'query' => $request->query(),
            'input' => $request->input(),
        ]);

        $success = false;
        $orderId = null;
        $transactionId = null;

        // ========== Method 1: Query String (GET) ==========
        if ($request->has('success')) {
            $success = in_array($request->get('success'), ['true', true, 1, '1'], true);
            $orderId = $request->get('order')
                ?? $request->get('order_id')
                ?? $request->get('merchant_order_id');
            $transactionId = $request->get('id')
                ?? $request->get('transaction_id')
                ?? $request->get('txn_response_code');

            Log::info('Method 1 (Query) detected', compact('success', 'orderId', 'transactionId'));
        }

        // ========== Method 2: obj wrapper (POST JSON) ==========
        if (!$orderId && $request->has('obj')) {
            $obj = $request->get('obj');
            $success = ($obj['success'] ?? false) === true
                || ($obj['success'] ?? false) === 'true';

            // Order ID يمكن يكون في أماكن مختلفة
            $orderId = $obj['order']['id']
                ?? $obj['order']['merchant_order_id']
                ?? $obj['merchant_order_id']
                ?? null;

            $transactionId = $obj['id']
                ?? $obj['transaction_id']
                ?? null;

            Log::info('Method 2 (obj wrapper) detected', compact('success', 'orderId', 'transactionId'));
        }

        // ========== Method 3: Direct JSON fields ==========
        if (!$orderId && $request->has('order')) {
            $order = $request->get('order');

            if (is_array($order)) {
                $orderId = $order['id'] ?? $order['merchant_order_id'] ?? null;
            } else {
                $orderId = $order;
            }

            $success = $request->get('pending') === false
                && $request->get('success') === true;

            $transactionId = $request->get('id')
                ?? $request->get('transaction_id');

            Log::info('Method 3 (Direct JSON) detected', compact('success', 'orderId', 'transactionId'));
        }

        // ========== Method 4: hmac verification (أكثر أماناً) ==========
        if (!$orderId && $request->has('hmac')) {
            $data = $request->only([
                'amount_cents',
                'created_at',
                'currency',
                'error_occured',
                'has_parent_transaction',
                'id',
                'integration_id',
                'is_3d_secure',
                'is_auth',
                'is_capture',
                'is_refunded',
                'is_standalone_payment',
                'is_voided',
                'order',
                'owner',
                'pending',
                'source_data_pan',
                'source_data_sub_type',
                'source_data_type',
                'success'
            ]);

            // التحقق من الـ HMAC (اختياري - للأمان الإضافي)
            $hmacSecret = env('PAYMOB_HMAC_SECRET');
            if ($hmacSecret) {
                $hmacData = $data;
                unset($hmacData['hmac']);
                ksort($hmacData);

                $string = '';
                foreach ($hmacData as $key => $value) {
                    if (is_array($value)) {
                        ksort($value);
                        $string .= implode('', $value);
                    } else {
                        $string .= $value;
                    }
                }

                $calculatedHmac = hash_hmac('sha512', $string, $hmacSecret);
                $providedHmac = $request->get('hmac');

                if ($calculatedHmac === $providedHmac) {
                    Log::info('HMAC Verified Successfully');
                } else {
                    Log::warning('HMAC Verification Failed', [
                        'calculated' => $calculatedHmac,
                        'provided' => $providedHmac,
                    ]);
                }
            }

            $success = $data['success'] === true || $data['success'] === 'true';
            $orderId = is_array($data['order']) ? $data['order']['id'] : $data['order'];
            $transactionId = $data['id'];

            Log::info('Method 4 (HMAC) detected', compact('success', 'orderId', 'transactionId'));
        }

        // ========== الخطوة النهائية: تحديث قاعدة البيانات ==========
        Log::info('Final Parsed Data', [
            'success' => $success,
            'order_id' => $orderId,
            'transaction_id' => $transactionId,
        ]);

        if ($success && $orderId) {
            $payment = Payment::where('paymob_order_id', $orderId)->first();

            if ($payment) {
                DB::beginTransaction();
                try {
                    $payment->update([
                        'status' => 'completed',
                        'transaction_id' => $transactionId ?? $payment->transaction_id,
                        'paid_at' => now(),
                        'payment_response' => json_encode($response),
                    ]);

                    $payment->appointment->update(['status' => 'confirmed']);

                    DB::commit();

                    Log::info('✅ Payment Completed Successfully', [
                        'payment_id' => $payment->id,
                        'appointment_id' => $payment->appointment_id,
                    ]);

                    return true;
                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error('❌ Payment Update Failed', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                }
            } else {
                Log::warning('⚠️ Payment Not Found in Database', ['order_id' => $orderId]);
            }
        } else {
            Log::warning('⚠️ Payment Failed or Missing Data', [
                'success' => $success,
                'order_id' => $orderId,
            ]);
        }

        return false;
    }
}
