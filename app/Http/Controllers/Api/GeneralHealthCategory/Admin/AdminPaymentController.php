<?php

namespace App\Http\Controllers\Api\GeneralHealthCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use Illuminate\Http\Request;
use App\Models\Payment;

class AdminPaymentController extends Controller
{
    /**
     * عرض جميع الدفعات
     * GET /api/admin/payments
     */
    public function index(Request $request)
    {
        $query = Payment::with(['user', 'appointment.doctor', 'appointment.hospital']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('transaction_id', 'like', '%' . $request->search . '%')
                    ->orWhereHas('user', function ($qu) use ($request) {
                        $qu->where('name', 'like', '%' . $request->search . '%')
                            ->orWhere('phone', 'like', '%' . $request->search . '%');
                    });
            });
        }

        $payments = $query->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'success' => true,
            'data' => PaymentResource::collection($payments),
            'meta' => [
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
            ],
            'statistics' => [
                'total_amount' => Payment::where('status', 'completed')->sum('amount'),
                'total_payments' => Payment::where('status', 'completed')->count(),
            ],
        ]);
    }

    /**
     * عرض تفاصيل دفعة
     * GET /api/admin/payments/{id}
     */
    public function show($id)
    {
        $payment = Payment::with([
            'user',
            'appointment.doctor',
            'appointment.hospital',
            'appointment.specialty'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PaymentResource($payment),
        ]);
    }
}
