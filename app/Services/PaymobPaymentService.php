<?php

namespace App\Services;

use App\Interfaces\PaymentGatewayInterface;
use App\Models\GeneralHealthCategory\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymobPaymentService extends BasePaymentService implements PaymentGatewayInterface
{
    protected $api_key;
    protected $integrations_id;
    protected $hmac_secret;

    public function __construct()
    {
        $this->base_url = env("PAYMOB_BASE_URL", "https://accept.paymob.com");
        $this->api_key = env("PAYMOB_API_KEY");
        $this->hmac_secret = env("PAYMOB_HMAC_SECRET");
        
        $this->header = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        // Integration IDs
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
        $response = $this->buildRequest('POST', '/api/auth/tokens', [
            'api_key' => $this->api_key
        ]);
        
        return $response->getData(true)['data']['token'] ?? null;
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
        
        // جلب الموعد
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
        $token = $this->generateToken();
        if (!$token) {
            return [
                'success' => false,
                'message' => 'فشل الاتصال ببوابة الدفع',
            ];
        }

        $this->header['Authorization'] = 'Bearer ' . $token;

        // تجهيز بيانات الطلب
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
                'transaction_id' => "PAYMOB-{$paymobOrderId}",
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
    public function callBack(Request $request): array
    {
        // Log كل البيانات للتتبع
        Log::info('=== PAYMOB CALLBACK RECEIVED ===', [
            'method' => $request->method(),
            'all_data' => $request->all(),
            'query' => $request->query(),
        ]);

        $data = $request->all();
        
        // استخراج البيانات من الـ callback
        $success = false;
        $orderId = null;
        $transactionId = null;

        // Method 1: Query String (GET callback)
        if ($request->has('success')) {
            $success = in_array($request->get('success'), ['true', true, 1, '1'], true);
            $orderId = $request->get('order') 
                ?? $request->get('merchant_order_id')
                ?? $request->get('order_id');
            $transactionId = $request->get('id') 
                ?? $request->get('transaction_id');
        }
        
        // Method 2: POST with 'obj' wrapper
        elseif ($request->has('obj')) {
            $obj = $request->get('obj');
            $success = ($obj['success'] ?? false) === true;
            
            // Order ID من داخل obj
            $orderId = $obj['order']['id'] 
                ?? $obj['order']['merchant_order_id'] 
                ?? $obj['merchant_order_id'] 
                ?? null;
            
            $transactionId = $obj['id'] ?? null;
        }
        
        // Method 3: Direct fields
        elseif ($request->has('order')) {
            $order = $request->get('order');
            $orderId = is_array($order) ? ($order['id'] ?? null) : $order;
            $success = $request->get('success') === true;
            $transactionId = $request->get('id');
        }

        Log::info('Parsed Callback Data', [
            'success' => $success,
            'order_id' => $orderId,
            'transaction_id' => $transactionId,
        ]);

        // التحقق من وجود البيانات المطلوبة
        if (!$orderId) {
            Log::warning('⚠️ No Order ID in Callback');
            return ['success' => false, 'message' => 'Order ID not found'];
        }

        // البحث عن الدفع في قاعدة البيانات
        $payment = Payment::where('paymob_order_id', $orderId)->first();

        if (!$payment) {
            Log::warning('⚠️ Payment Not Found', ['order_id' => $orderId]);
            return ['success' => false, 'message' => 'Payment not found'];
        }

        // تحديث حالة الدفع
        if ($success) {
            DB::beginTransaction();
            try {
                $payment->update([
                    'status' => 'completed',
                    'transaction_id' => $transactionId ?? $payment->transaction_id,
                    'paid_at' => now(),
                    // هنا بنحفظ البيانات الكاملة من Paymob (دي الأهم)
                    'payment_response' => json_encode($data),
                ]);

                // تحديث حالة الموعد
                $payment->appointment->update(['status' => 'confirmed']);

                DB::commit();

                Log::info('✅ Payment Completed Successfully', [
                    'payment_id' => $payment->id,
                    'appointment_id' => $payment->appointment_id,
                ]);

                return [
                    'success' => true,
                    'message' => 'Payment completed successfully',
                    'payment_id' => $payment->id,
                ];
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('❌ Payment Update Failed', [
                    'error' => $e->getMessage(),
                ]);
                return ['success' => false, 'message' => 'Database error'];
            }
        } else {
            // الدفع فشل
            $payment->update([
                'status' => 'failed',
                'payment_response' => json_encode($data),
            ]);
            
            Log::warning('❌ Payment Failed', ['order_id' => $orderId]);
            return ['success' => false, 'message' => 'Payment failed'];
        }
    }
}