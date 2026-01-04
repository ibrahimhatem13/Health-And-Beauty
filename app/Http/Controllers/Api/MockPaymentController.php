<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\GeneralHealthCategory\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MockPaymentController extends Controller
{
    /**
     * دفع تجريبي (Mock) - بدون Paymob
     * POST /api/payments/mock
     */
    public function mockPayment(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'payment_method' => 'required|in:card,wallet,cash',
            'should_succeed' => 'sometimes|boolean', // true = نجاح, false = فشل
        ]);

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
            // محاكاة الدفع
            $shouldSucceed = $request->input('should_succeed', true);
            $transactionId = 'MOCK-TXN-' . time() . rand(1000, 9999);

            if ($shouldSucceed) {
                // الدفع نجح
                $payment = Payment::create([
                    'appointment_id' => $appointment->id,
                    'user_id' => $userId,
                    'amount' => $appointment->total_amount,
                    'payment_method' => $request->payment_method,
                    'transaction_id' => $transactionId,
                    'status' => 'completed',
                    'paid_at' => now(),
                ]);

                $appointment->update(['status' => 'confirmed']);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'تم الدفع بنجاح (Mock)',
                    'data' => [
                        'payment' => new PaymentResource($payment),
                        'appointment' => [
                            'id' => $appointment->id,
                            'status' => $appointment->status,
                        ],
                    ],
                ], 201);
            } else {
                // الدفع فشل
                $payment = Payment::create([
                    'appointment_id' => $appointment->id,
                    'user_id' => $userId,
                    'amount' => $appointment->total_amount,
                    'payment_method' => $request->payment_method,
                    'transaction_id' => $transactionId,
                    'status' => 'failed',
                ]);

                DB::commit();

                return response()->json([
                    'success' => false,
                    'message' => 'فشل الدفع (Mock)',
                    'data' => [
                        'payment' => new PaymentResource($payment),
                    ],
                ], 400);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'خطأ في معالجة الدفع',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * عرض جميع الدفعات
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
}