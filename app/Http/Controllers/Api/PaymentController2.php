<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InitiatePaymentRequest;
use App\Http\Requests\ProcessPaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\GeneralHealthCategory\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Services\PaymobService;
use Illuminate\Support\Facades\DB;

class PaymentController2 extends Controller
{

    private PaymobService $paymobService;

    public function __construct(PaymobService $paymobService)
    {
        $this->paymobService = $paymobService;
    }

    /**
     * بدء عملية الدفع
     * POST /api/payments/initiate
     */
    public function initiate(InitiatePaymentRequest $request)
    {
        $userId = $request->user()->id;
        $appointment = Appointment::where('user_id', $userId)
            ->with(['user', 'hospital', 'doctor'])
            ->findOrFail($request->appointment_id);

        // التحقق من أن الحجز لم يتم دفعه بعد
        if ($appointment->payment && $appointment->payment->status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'تم دفع هذا الحجز بالفعل',
            ], 400);
        }

        DB::beginTransaction();
        try {
            // 1. الحصول على Auth Token
            $authToken = $this->paymobService->authenticate();
            if (!$authToken) {
                throw new \Exception('فشل الاتصال بخدمة الدفع');
            }

            // 2. إنشاء Order
            $orderId = $this->paymobService->createOrder(
                $authToken,
                $appointment->total_amount,
                [
                    [
                        'name' => "حجز في {$appointment->hospital->name}",
                        'amount_cents' => $appointment->total_amount * 100,
                        'description' => "موعد مع د. {$appointment->doctor->name}",
                        'quantity' => 1,
                    ]
                ]
            );

            if (!$orderId) {
                throw new \Exception('فشل إنشاء طلب الدفع');
            }

            // 3. الحصول على Payment Key
            $billingData = [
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
                'country' => 'EGY',
                'state' => 'NA',
            ];

            $paymentKey = $this->paymobService->getPaymentKey(
                $authToken,
                $orderId,
                $appointment->total_amount,
                $billingData
            );

            if (!$paymentKey) {
                throw new \Exception('فشل الحصول على مفتاح الدفع');
            }

            // 4. إنشاء سجل الدفع
            $payment = Payment::create([
                'appointment_id' => $appointment->id,
                'user_id' => $userId,
                'amount' => $appointment->total_amount,
                'payment_method' => $request->payment_method,
                'transaction_id' => "ORDER-{$orderId}",
                'status' => 'pending',
                'paymob_order_id' => $orderId,
            ]);

            DB::commit();

            // 5. إرجاع رابط الدفع
            $paymentUrl = $this->paymobService->buildPaymentUrl($paymentKey);

            return response()->json([
                'success' => true,
                'message' => 'تم إنشاء رابط الدفع بنجاح',
                'data' => [
                    'payment_id' => $payment->id,
                    'payment_url' => $paymentUrl,
                    'order_id' => $orderId,
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'فشل بدء عملية الدفع',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Callback من Paymob بعد إتمام الدفع
     * POST /api/payments/callback
     */
    public function callback(Request $request)
    {
        // التحقق من صحة الـ Callback
        if (!$this->paymobService->verifyCallback($request->all())) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized callback',
            ], 401);
        }

        $orderId = $request->input('order');
        $success = $request->input('success') === 'true';
        $transactionId = $request->input('id');

        $payment = Payment::where('paymob_order_id', $orderId)->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found',
            ], 404);
        }

        DB::beginTransaction();
        try {
            if ($success) {
                // الدفع نجح
                $payment->update([
                    'status' => 'completed',
                    'transaction_id' => $transactionId,
                    'paid_at' => now(),
                ]);

                // تحديث حالة الحجز
                $payment->appointment->update(['status' => 'confirmed']);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Payment completed successfully',
                ]);
            } else {
                // الدفع فشل
                $payment->update([
                    'status' => 'failed',
                ]);

                DB::commit();

                return response()->json([
                    'success' => false,
                    'message' => 'Payment failed',
                ]);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error processing payment',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * التحقق من حالة الدفع
     * GET /api/payments/{id}/status
     */
    public function checkStatus($id)
    {
        $payment = Payment::where('user_id', request()->user()->id)
            ->with('appointment')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'payment_id' => $payment->id,
                'status' => $payment->status,
                'amount' => $payment->amount,
                'transaction_id' => $payment->transaction_id,
                'appointment_status' => $payment->appointment->status,
            ],
        ]);
    }

    /**
     * عرض جميع الدفعات للمستخدم الحالي
     * GET /api/payments
     */
    public function index(Request $request)
    {
        $payments = Payment::where('user_id', $request->user()->id)
            ->with(['appointment.doctor', 'appointment.hospital'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => PaymentResource::collection($payments),
            'meta' => [
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
            ],
        ]);
    }
    /**
     * معالجة الدفع
     * POST /api/payments
     */
    public function process(ProcessPaymentRequest $request)
    {
        $userId = $request->user()->id;
        $appointment = Appointment::where('user_id', $userId)
            ->findOrFail($request->appointment_id);

        // التحقق من أن الحجز لم يتم دفعه بعد
        if ($appointment->payment && $appointment->payment->status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'تم دفع هذا الحجز بالفعل',
            ], 400);
        }

        DB::beginTransaction();

        try {
            // هنا المفروض تتكامل مع Payment Gateway حقيقي
            // لكن دلوقتي هنعمل Mock Payment

            $transactionId = 'TXN-' . time() . rand(1000, 9999);
            $cardLastFour = null;

            if ($request->payment_method === 'card') {
                $cardLastFour = substr($request->card_number, -4);
            }

            // إنشاء الدفع
            $payment = Payment::create([
                'appointment_id' => $appointment->id,
                'user_id' => $userId,
                'amount' => $appointment->total_amount,
                'payment_method' => $request->payment_method,
                'transaction_id' => $transactionId,
                'card_last_four' => $cardLastFour,
                'status' => 'completed',
                'paid_at' => now(),
            ]);

            // تحديث حالة الحجز
            $appointment->update(['status' => 'confirmed']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم الدفع بنجاح',
                'data' => [
                    'payment' => new PaymentResource($payment),
                    'appointment' => [
                        'id' => $appointment->id,
                        'status' => $appointment->status,
                    ],
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'فشل الدفع',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * عرض تفاصيل دفعة
     * GET /api/payments/{id}
     */
    public function show(Request $request, $id)
    {
        $payment = Payment::where('user_id', $request->user()->id)
            ->with('appointment')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PaymentResource($payment),
        ]);
    }
}
