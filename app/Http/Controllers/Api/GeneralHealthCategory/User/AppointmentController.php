<?php

namespace App\Http\Controllers\Api\GeneralHealthCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\GeneralHealthCategory\Appointment\StoreAppointmentRequest;
use App\Http\Requests\GeneralHealthCategory\Appointment\UpdateAppointmentRequest;
use App\Http\Resources\GeneralHeathCategory\AppointmentResource;
use App\Models\GeneralHealthCategory\Appointment;
use App\Models\GeneralHealthCategory\Doctor;
use App\Models\GeneralHealthCategory\DoctorSchedule;
use App\Models\GeneralHealthCategory\Hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    /**
     * عرض حجوزات اليوزر
     * GET /api/appointments
     */
    public function index(Request $request)
    {
        $query = Appointment::where('user_id', $request->user()->id)
            ->with(['hospital.city', 'doctor', 'specialty', 'payment']);

        // فلتر حسب الحالة (دقيق - بدون إضافات)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // فلتر حسب التاريخ
        if ($request->filled('date_from')) {
            $query->whereDate('appointment_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('appointment_date', '<=', $request->date_to);
        }

        // الترتيب (الأحدث أولاً)
        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate($request->per_page ?? 10);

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
     * إنشاء حجز جديد
     * POST /api/appointments
     */
    public function store(StoreAppointmentRequest $request)
    {
        $userId = $request->user()->id;

        // التحقق من أن الموعد متاح
        $existingAppointment = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->appointment_date)
            ->where('appointment_time', $request->appointment_time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($existingAppointment) {
            return response()->json([
                'success' => false,
                'message' => 'هذا الموعد محجوز بالفعل',
            ], 400);
        }

        // جلب معلومات الدكتور
        // التحقق من أن الدكتور في نفس المستشفى
        $doctor = Doctor::where('id', $request->doctor_id)
            ->where('hospital_id', $request->hospital_id)
            ->firstOrFail();

        // التحقق من أن اليوم في جدول الدكتور
        $dayOfWeek = strtolower(date('l', strtotime($request->appointment_date)));
        $schedule = DoctorSchedule::where('doctor_id', $request->doctor_id)
            ->where('is_available', true)
            ->first();

        if (!$schedule) {
            return response()->json([
                'success' => false,
                'message' => 'الدكتور غير متاح في هذا اليوم',
            ], 400);
        }

        DB::beginTransaction();

        try {
            $hospital = Hospital::findOrFail($request->hospital_id);
            // حساب الأسعار            
            $hospitalFee = $hospital->price_range;
            $appFee = $hospitalFee * 0.30;
            $totalAmount = $hospitalFee + $appFee;
            // إنشاء الحجز
            $appointment = Appointment::create([
                'user_id' => $userId,
                'hospital_id' => $request->hospital_id,
                'specialty_id' => $request->specialty_id,
                'doctor_id' => $request->doctor_id,
                'doctor_schedule_id' => $request->doctor_schedule_id,
                'appointment_date' => $request->appointment_date,
                'appointment_time' => $request->appointment_time,
                'notes' => $request->notes,
                'status' => 'pending',
                'consultation_fee' => $hospitalFee,
                'app_fee' => $appFee,
                'total_amount' => $totalAmount,
            ]);

            // تحديث الـ schedule ليصبح غير متاح
            $schedule->update(['is_available' => false]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم إنشاء الحجز بنجاح',
                'data' => new AppointmentResource($appointment->load(['hospital', 'doctor', 'specialty'])),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إنشاء الحجز',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * عرض تفاصيل حجز
     * GET /api/appointments/{id}
     */
    public function show(Request $request, $id)
    {
        $appointment = Appointment::where('user_id', $request->user()->id)
            ->with(['hospital', 'doctor', 'specialty', 'payment'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new AppointmentResource($appointment),
        ]);
    }

    /**
     * تحديث موعد (قبل تأكيده فقط)
     * PUT /api/appointments/{id}
     */
    public function update(UpdateAppointmentRequest $request, $id)
    {
        $appointment = Appointment::where('user_id', $request->user()->id)
            ->findOrFail($id);

        // التحقق من أن الموعد لم يتم تأكيده أو دفعه
        if ($appointment->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تعديل موعد تم تأكيده أو إلغاؤه',
            ], 400);
        }

        // الدكتور والتاريخ والوقت الجديد (أو القديم لو ما اتغيروش)
        $doctorId = $request->input('doctor_id', $appointment->doctor_id);
        $appointmentDate = $request->input('appointment_date', $appointment->appointment_date);
        $appointmentTime = $request->input('appointment_time', $appointment->appointment_time);

        // التحقق من توفر الدكتور في الوقت الجديد (فقط لو البيانات اتغيرت)
        $dataChanged = (
            $doctorId != $appointment->doctor_id ||
            $appointmentDate != $appointment->appointment_date ||
            $appointmentTime != $appointment->appointment_time
        );

        if ($dataChanged) {
            $existingAppointment = Appointment::where('doctor_id', $doctorId)
                ->where('appointment_date', $appointmentDate)
                ->where('appointment_time', $appointmentTime)
                ->where('id', '!=', $id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->exists();

            if ($existingAppointment) {
                return response()->json([
                    'success' => false,
                    'message' => 'هذا الموعد محجوز بالفعل',
                ], 400);
            }
        }

        $appointment->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الموعد بنجاح',
            'data' => new AppointmentResource($appointment->load([
                'hospital',
                'specialty',
                'doctor',
                'payment'
            ])),
        ]);
    }

    /**
     * إلغاء حجز
     * POST /api/appointments/{id}/cancel
     */
    public function cancel(Request $request, $id)
    {
        $appointment = Appointment::where('user_id', $request->user()->id)
            ->findOrFail($id);

        if ($appointment->status === 'cancelled') {
            return response()->json([
                'success' => false,
                'message' => 'الحجز ملغي بالفعل',
            ], 400);
        }

        $appointment->update(['status' => 'cancelled']);

        // إعادة الـ schedule متاح
        if ($appointment->schedule) {
            $appointment->schedule->update(['is_available' => true]);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم إلغاء الحجز بنجاح',
        ]);
    }
}
