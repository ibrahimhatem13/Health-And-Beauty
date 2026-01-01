<?php

namespace App\Http\Controllers\Api\GeneralHealthCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\GeneralHeathCategory\DoctorResource;
use App\Models\GeneralHealthCategory\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * عرض كل الدكاترة بناءً على المستشفى
     * GET /api/doctors
     */
    public function index(Request $request)
    {
        $query = Doctor::active()->with(['hospital', 'specialty']);

        if ($request->has('hospital_id')) {
            $query->where('hospital_id', $request->hospital_id);
        }

        if ($request->has('specialty_id')) {
            $query->where('specialty_id', $request->specialty_id);
        }

        $doctors = $query->orderBy('rating', 'desc')->paginate(10);

        return DoctorResource::collection($doctors);
    }

    /**
     * عرض تفاصيل دكتور
     * GET /api/doctors/{id}
     */
    public function show($id)
    {
        $doctor = Doctor::with(['hospital', 'specialty'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new DoctorResource($doctor),
        ]);
    }

    /**
     * عرض كل المواعيد لدكتور
     * GET /api/doctors/{id}/schedules
     */
    public function schedules($id)
    {
        $doctor = Doctor::findOrFail($id);

        // جلب كل المواعيد القادمة
        $schedules = $doctor->schedules()
            ->upcoming()           // فقط من اليوم فصاعدًا
            ->orderBy('date')
            ->orderBy('time')
            ->get();

        // تحويل النتيجة ل JSON
        $data = $schedules->map(function ($slot) {
            return [
                'id' => $slot->id,
                'date' => $slot->date->format('Y-m-d'),
                'time' => $slot->time,
                'is_available' => $slot->is_available,
                'appointment_id' => $slot->appointment?->id, // إذا محجوز
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * عرض المواعيد المتاحة لدكتور في تاريخ معين
     * GET /api/doctors/{id}/available-slots
     */
    public function availableSlots(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
        ]);

        $doctor = Doctor::findOrFail($id);
        $slots = $doctor->getAvailableSlots($request->date);

        return response()->json([
            'success' => true,
            'data' => [
                'date' => $request->date,
                'slots' => $slots->map(function ($slot) {
                    return [
                        'id' => $slot->id,
                        'time' => $slot->time,
                        'is_available' => $slot->is_available,
                    ];
                }),
            ],
        ]);
    }

    
}
