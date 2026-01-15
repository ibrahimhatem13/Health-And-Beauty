<?php

namespace App\Http\Controllers\Api\GeneralHealthCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\RatingResource ;
use App\Models\GeneralHealthCategory\Appointment;
use App\Models\GeneralHealthCategory\Doctor;
use App\Models\GeneralHealthCategory\Hospital;
use App\Models\Rating;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RatingHospitalAndDoctorController extends Controller
{
    /**
     * تقييم المستشفى/العيادة والدكتور بعد انتهاء الموعد
     * POST /api/ratings
     */
    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'hospital_rating' => 'required|integer|min:1|max:5',
            'hospital_comment' => 'nullable|string|max:500',
            'doctor_rating' => 'required|integer|min:1|max:5',
            'doctor_comment' => 'nullable|string|max:500',
        ]);

        $userId = $request->user()->id;
        $appointment = Appointment::where('user_id', $userId)
            ->where('id', $request->appointment_id)
            ->with(['hospital', 'doctor'])
            ->firstOrFail();

        // التحقق من أن الموعد مكتمل
        if ($appointment->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'يمكنك التقييم فقط بعد إتمام الموعد',
            ], 400);
        }

        // التحقق من عدم التقييم مسبقاً
        $existingRating = Rating::where('user_id', $userId)
            ->where('appointment_id', $appointment->id)
            ->exists();

        if ($existingRating) {
            return response()->json([
                'success' => false,
                'message' => 'لقد قمت بتقييم هذا الموعد بالفعل',
            ], 400);
        }

        DB::beginTransaction();
        try {
            // تقييم المستشفى/العيادة
            $hospitalRating = Rating::create([
                'user_id' => $userId,
                'appointment_id' => $appointment->id,
                'ratable_type' => Hospital::class,
                'ratable_id' => $appointment->hospital_id,
                'rating' => $request->hospital_rating,
                'comment' => $request->hospital_comment,
            ]);

            // تقييم الدكتور
            $doctorRating = Rating::create([
                'user_id' => $userId,
                'appointment_id' => $appointment->id,
                'ratable_type' => Doctor::class,
                'ratable_id' => $appointment->doctor_id,
                'rating' => $request->doctor_rating,
                'comment' => $request->doctor_comment,
            ]);

            // تحديث متوسط التقييمات في المستشفى
            $avgHospitalRating = Rating::where('ratable_type', Hospital::class)
                ->where('ratable_id', $appointment->hospital_id)
                ->avg('rating');
            $appointment->hospital->update(['rating' => round($avgHospitalRating, 1)]);

            // تحديث متوسط التقييمات في الدكتور
            $avgDoctorRating = Rating::where('ratable_type', Doctor::class)
                ->where('ratable_id', $appointment->doctor_id)
                ->avg('rating');
            $appointment->doctor->update(['rating' => round($avgDoctorRating, 1)]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم التقييم بنجاح',
                'data' => [
                    'hospital_rating' => new RatingResource($hospitalRating),
                    'doctor_rating' => new RatingResource($doctorRating),
                ],
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'فشل التقييم',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * تحديث تقييم موجود
     */
    public function update(Request $request, $id): JsonResponse
    {
        $rating = Rating::where('user_id', auth()->id())
            ->findOrFail($id);

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $rating->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        // تحديث متوسط التقييم
        $ratable = $rating->ratable;
        if ($ratable && method_exists($ratable, 'updateRating')) {
            $ratable->updateRating();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث التقييم بنجاح',
            'data' => new RatingResource($rating->load('user'))
        ]);
    }

    /**
     * عرض تقييمات مستشفى/عيادة
     * GET /api/hospitals/{id}/ratings
     */
    public function hospitalRatings($id)
    {
        $hospital = Hospital::findOrFail($id);
        $ratings = $hospital->ratings()
            ->with('user:id,username')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => RatingResource::collection($ratings),
            'meta' => [
                'current_page' => $ratings->currentPage(),
                'last_page' => $ratings->lastPage(),
                'per_page' => $ratings->perPage(),
                'total' => $ratings->total(),
                'average_rating' => $hospital->rating,
            ],
        ]);
    }

    /**
     * عرض تقييمات دكتور
     * GET /api/doctors/{id}/ratings
     */
    public function doctorRatings($id)
    {
        $doctor = Doctor::findOrFail($id);
        $ratings = $doctor->ratings()
            ->with('user:id,username')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => RatingResource::collection($ratings),
            'meta' => [
                'current_page' => $ratings->currentPage(),
                'last_page' => $ratings->lastPage(),
                'per_page' => $ratings->perPage(),
                'total' => $ratings->total(),
                'average_rating' => $doctor->rating,
            ],
        ]);
    }

        /**
     * حذف تقييم
     */
    public function destroy($id): JsonResponse
    {
        $rating = Rating::where('user_id', auth()->id())
            ->findOrFail($id);

        $ratable = $rating->ratable;
        $rating->delete();

        // تحديث متوسط التقييم
        if ($ratable && method_exists($ratable, 'updateRating')) {
            $ratable->updateRating();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم حذف التقييم بنجاح'
        ]);
    }

    /**
     * الحصول على تقييم المستخدم لمنتج أو شركة
     */
    public function getUserRating(Request $request): JsonResponse
    {
        $request->validate([
            'ratable_type' => 'required|string',
            'ratable_id' => 'required|integer',
        ]);

        $rating = Rating::where('user_id', auth()->id())
            ->where('ratable_type', $request->ratable_type)
            ->where('ratable_id', $request->ratable_id)
            ->first();

        if (!$rating) {
            return response()->json([
                'success' => true,
                'data' => null,
                'message' => 'لم تقم بتقييم هذا العنصر بعد'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => new RatingResource($rating->load('user'))
        ]);
    }

    /**
     * توزيع التقييمات (عدد كل نجمة)
     */
    private function getRatingsBreakdown($model): array
    {
        $breakdown = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $model->ratings()->where('rating', $i)->count();
            $breakdown[$i . '_stars'] = $count;
        }
        return $breakdown;
    }
}