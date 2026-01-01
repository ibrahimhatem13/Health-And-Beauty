<?php

namespace App\Http\Controllers\Api\GeneralHealthCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GeneralHealthCategory\Doctor\StoreDoctorRequest;
use App\Http\Requests\GeneralHealthCategory\Doctor\UpdateDoctorRequest;
use App\Http\Requests\GeneralHealthCategory\DoctorSchedule\UpdateDoctorScheduleRequest;
use App\Http\Resources\GeneralHeathCategory\DoctorResource;
use App\Http\Resources\GeneralHeathCategory\DoctorScheduleResource;
use App\Models\GeneralHealthCategory\Doctor;
use App\Models\GeneralHealthCategory\DoctorSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminDoctorController extends Controller
{
    /**
     * عرض جميع الدكاترة
     * GET /api/admin/doctors
     */
    public function index(Request $request)
    {
        $query = Doctor::with(['hospital', 'specialty']);

        // Filters
        if ($request->filled('hospital_id')) {
            $query->where('hospital_id', $request->hospital_id);
        }

        if ($request->filled('specialty_id')) {
            $query->where('specialty_id', $request->specialty_id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $doctors = $query->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'success' => true,
            'data' => DoctorResource::collection($doctors),
            'meta' => [
                'current_page' => $doctors->currentPage(),
                'last_page' => $doctors->lastPage(),
                'per_page' => $doctors->perPage(),
                'total' => $doctors->total(),
            ],
        ]);
    }

    /**
     * إنشاء دكتور جديد
     * POST /api/admin/doctors
     */
    public function store(StoreDoctorRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('doctors', 'public');
        }

        $doctor = Doctor::create($data);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء الدكتور بنجاح',
            'data' => new DoctorResource($doctor->load(['hospital', 'specialty'])),
        ], 201);
    }

    /**
     * عرض تفاصيل دكتور
     * GET /api/admin/doctors/{id}
     */
    public function show($id)
    {
        $doctor = Doctor::with(['hospital', 'specialty', 'schedules'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new DoctorResource($doctor),
        ]);
    }

    /**
     * تحديث دكتور
     * PUT /api/admin/doctors/{id}
     */
    public function update(UpdateDoctorRequest $request, $id)
    {
        $doctor = Doctor::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($doctor->image) {
                Storage::disk('public')->delete($doctor->image);
            }
            $data['image'] = $request->file('image')->store('doctors', 'public');
        }

        $doctor->update($data);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الدكتور بنجاح',
            'data' => new DoctorResource($doctor->load(['hospital', 'specialty'])),
        ]);
    }

    /**
     * حذف دكتور
     * DELETE /api/admin/doctors/{id}
     */
    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);

        if ($doctor->image) {
            Storage::disk('public')->delete($doctor->image);
        }

        $doctor->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الدكتور بنجاح',
        ]);
    }

    //////////////// Doctor Schedule ////////////////

    /**
     * عرض جدول الدكتور
     * GET /api/admin/doctors/{id}/schedule
     */
    public function getSchedule($id)
    {
        $doctor = Doctor::findOrFail($id);
        $schedules = $doctor->schedules()->orderBy('date')->get();

        return response()->json([
            'success' => true,
            'data' => DoctorScheduleResource::collection($schedules),
        ]);
    }

    /**
     *  تحديث جدول الدكتور بالكامل 
     * POST /api/admin/doctors/{id}/schedule
     */
    public function updateSchedule(UpdateDoctorScheduleRequest $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        DB::beginTransaction();
        try {
            // حذف الجدول القديم
            $doctor->schedules()->delete();

            // إضافة الجدول الجديد
            foreach ($request->schedules as $schedule) {
                DoctorSchedule::create([
                    'doctor_id' => $doctor->id,
                    'date' => $schedule['date'],
                    "time" => $schedule['time'],
                    'is_available' => $schedule['is_available'] ?? true,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث جدول الدكتور بنجاح',
                'data' => DoctorScheduleResource::collection($doctor->schedules()->get()),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'فشل تحديث الجدول',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // /**
    //  * حذف يوم من الجدول
    //  * DELETE /api/admin/doctors/schedule/{scheduleId}
    //  */
    // public function destroySchedule($scheduleId)
    // {
    //     $schedule = DoctorSchedule::findOrFail($scheduleId);
    //     $schedule->delete();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'تم حذف اليوم من الجدول بنجاح',
    //     ]);
    // }

}
