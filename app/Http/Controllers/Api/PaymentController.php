<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProcessPaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\GeneralHealthCategory\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{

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
