<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Interfaces\PaymentGatewayInterface;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected PaymentGatewayInterface $paymentGateway;

    public function __construct(PaymentGatewayInterface $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    /**
     * بدء عملية الدفع
     * POST /api/payments/process
     */
    public function paymentProcess(Request $request)
    {
        $result = $this->paymentGateway->sendPayment($request);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'] ?? 'تم إنشاء رابط الدفع بنجاح',
                'data' => [
                    'payment_url' => $result['url'],
                ],
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'] ?? 'فشل إنشاء رابط الدفع',
        ], 400);
    }

    /**
     * Callback من Paymob
     * POST|GET /api/payments/callback
     */
    public function callBack(Request $request)
    {
        $result = $this->paymentGateway->callBack($request);
        
        if ($result['success']) {
            // صفحة نجاح
            return response()->view('payment-success', [
                'message' => 'تم الدفع بنجاح',
                'payment_id' => $result['payment_id'] ?? null,
            ]);
        }
        
        // صفحة فشل
        return response()->view('payment-failed', [
            'message' => $result['message'] ?? 'فشل الدفع',
        ]);
    }
    /**
     * صفحة نجاح الدفع
     */
    public function success()
    {
        return view('payment-success');
    }

    /**
     * صفحة فشل الدفع
     */
    public function failed()
    {
        return view('payment-failed');
    }

    /**
     * عرض جميع الدفعات للمستخدم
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

    /**
     * التحقق من حالة الدفع
     * GET /api/payments/{id}/status
     */
    public function checkStatus(Request $request, $id)
    {
        $payment = Payment::where('user_id', $request->user()->id)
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
}