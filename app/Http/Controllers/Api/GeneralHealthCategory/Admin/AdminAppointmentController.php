<?php

namespace App\Http\Controllers\Api\GeneralHealthCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\GeneralHeathCategory\AppointmentResource;
use App\Models\GeneralHealthCategory\Appointment;
use Illuminate\Http\Request;

class AdminAppointmentController extends Controller
{
    /**
     * عرض جميع الحجوزات
     * GET /api/admin/appointments
     */
    public function index(Request $request)
    {
        $query = Appointment::with(['user', 'hospital', 'doctor', 'specialty', 'payment']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('hospital_id')) {
            $query->where('hospital_id', $request->hospital_id);
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('appointment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('appointment_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'success' => true,
            'data' => AppointmentResource::collection($appointments),
            'meta' => [
                'current_page' => $appointments->currentPage(),
                'last_page' => $appointments->lastPage(),
                'per_page' => $appointments->perPage(),
                'total' => $appointments->total(),
            ],
        ]);
    }

    /**
     * عرض تفاصيل حجز
     * GET /api/admin/appointments/{id}
     */
    public function show($id)
    {
        $appointment = Appointment::with([
            'user',
            'hospital',
            'doctor',
            'specialty',
            'payment'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new AppointmentResource($appointment),
        ]);
    }

    /**
     * تحديث حالة الحجز
     * PUT /api/admin/appointments/{id}/status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $appointment = Appointment::findOrFail($id);
        $oldStatus = $appointment->status;
        $appointment->update(['status' => $request->status]);

        // إطلاق Event عند إتمام الموعد
        if ($request->status === 'completed' && $oldStatus !== 'completed') {
            event(new \App\Events\AppointmentCompleted($appointment));
        }
        
        return response()->json([
            'success' => true,
            'message' => 'تم تحديث حالة الحجز بنجاح',
            'data' => new AppointmentResource($appointment->load([
                'user',
                'hospital',
                'doctor',
                'specialty',
                'payment'
            ])),
        ]);
    }

    /**
     * حذف حجز
     * DELETE /api/admin/appointments/{id}
     */
    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);

        // Check if appointment has payment
        if ($appointment->payment && $appointment->payment->status === 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف حجز تم دفعه',
            ], 400);
        }

        $appointment->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الحجز بنجاح',
        ]);
    }
}
