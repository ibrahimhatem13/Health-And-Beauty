<?php

namespace App\Http\Controllers\Api\FitnessCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FitnessCategory\PlanWeekExercise\StoreFitnessPlanWeekExerciseRequest;
use App\Http\Requests\FitnessCategory\PlanWeekExercise\UpdateFitnessPlanWeekExerciseRequest;
use App\Http\Resources\FitnessCategory\FitnessPlanWeekExerciseResource;
use App\Models\FitnessCategory\FitnessPlanWeekExercise;
use App\Models\FitnessCategory\FitnessPlanWeek;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminFitnessPlanWeekExerciseController extends Controller
{
    /**
     * عرض كل التمارين في أسبوع معين
     */
    public function index(Request $request): JsonResponse
    {
        $query = FitnessPlanWeekExercise::with(['exercise.category', 'planWeek']);

        // Filter by plan_week_id
        if ($request->has('plan_week_id')) {
            $query->where('plan_week_id', $request->plan_week_id);
        }

        // Filter by day_number
        if ($request->has('day_number')) {
            $query->where('day_number', $request->day_number);
        }

        // Sort by order
        $query->orderBy('day_number')->orderBy('order');

        $exercises = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => FitnessPlanWeekExerciseResource::collection($exercises),
            'meta' => [
                'current_page' => $exercises->currentPage(),
                'last_page' => $exercises->lastPage(),
                'per_page' => $exercises->perPage(),
                'total' => $exercises->total(),
            ]
        ]);
    }

    /**
     * إضافة تمرين لأسبوع معين
     */
    public function store(StoreFitnessPlanWeekExerciseRequest $request): JsonResponse
    {
        $data = $request->validated();

        // التحقق من أن الأسبوع موجود
        $planWeek = FitnessPlanWeek::find($data['plan_week_id']);

        if (!$planWeek) {
            return response()->json([
                'success' => false,
                'message' => 'Plan week not found'
            ], 404);
        }

        // التحقق من عدم تكرار نفس التمرين في نفس اليوم
        $exists = FitnessPlanWeekExercise::where('plan_week_id', $data['plan_week_id'])
            ->where('exercise_id', $data['exercise_id'])
            ->where('day_number', $data['day_number'])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'This exercise already exists in this day'
            ], 422);
        }

        $planWeekExercise = FitnessPlanWeekExercise::create($data);
        $planWeekExercise->load(['exercise.category', 'planWeek']);

        return response()->json([
            'success' => true,
            'message' => 'Exercise added to plan week successfully',
            'data' => new FitnessPlanWeekExerciseResource($planWeekExercise)
        ], 201);
    }

    /**
     * عرض تمرين واحد من الأسبوع
     */
    public function show(FitnessPlanWeekExercise $planWeekExercise): JsonResponse
    {
        $planWeekExercise->load(['exercise.category', 'planWeek.plan']);

        return response()->json([
            'success' => true,
            'data' => new FitnessPlanWeekExerciseResource($planWeekExercise)
        ]);
    }

    /**
     * تحديث تمرين في الأسبوع
     */
    public function update(UpdateFitnessPlanWeekExerciseRequest $request, FitnessPlanWeekExercise $planWeekExercise): JsonResponse
    {
        $data = $request->validated();

        // إذا تم تغيير plan_week_id أو exercise_id أو day_number، تحقق من عدم التكرار
        if (isset($data['plan_week_id']) || isset($data['exercise_id']) || isset($data['day_number'])) {
            $planWeekId = $data['plan_week_id'] ?? $planWeekExercise->plan_week_id;
            $exerciseId = $data['exercise_id'] ?? $planWeekExercise->exercise_id;
            $dayNumber = $data['day_number'] ?? $planWeekExercise->day_number;

            $exists = FitnessPlanWeekExercise::where('plan_week_id', $planWeekId)
                ->where('exercise_id', $exerciseId)
                ->where('day_number', $dayNumber)
                ->where('id', '!=', $planWeekExercise->id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'This exercise already exists in this day'
                ], 422);
            }
        }

        $planWeekExercise->update($data);
        $planWeekExercise->load(['exercise.category', 'planWeek']);

        return response()->json([
            'success' => true,
            'message' => 'Plan week exercise updated successfully',
            'data' => new FitnessPlanWeekExerciseResource($planWeekExercise)
        ]);
    }

    /**
     * حذف تمرين من الأسبوع
     */
    public function destroy(FitnessPlanWeekExercise $planWeekExercise): JsonResponse
    {
        $planWeekExercise->delete();

        return response()->json([
            'success' => true,
            'message' => 'Exercise removed from plan week successfully'
        ]);
    }

    /**
     * إضافة تمارين متعددة لأسبوع معين
     */
    public function bulkStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plan_week_id' => 'required|exists:fitness_plan_weeks,id',
            'exercises' => 'required|array|min:1',
            'exercises.*.exercise_id' => 'required|exists:fitness_exercises,id',
            'exercises.*.day_number' => 'required|integer|min:1|max:7',
            'exercises.*.order' => 'required|integer|min:1',
        ]);

        $planWeek = FitnessPlanWeek::find($validated['plan_week_id']);

        if (!$planWeek) {
            return response()->json([
                'success' => false,
                'message' => 'Plan week not found'
            ], 404);
        }

        $created = [];
        $errors = [];

        foreach ($validated['exercises'] as $index => $exerciseData) {
            // التحقق من عدم التكرار
            $exists = FitnessPlanWeekExercise::where('plan_week_id', $validated['plan_week_id'])
                ->where('exercise_id', $exerciseData['exercise_id'])
                ->where('day_number', $exerciseData['day_number'])
                ->exists();

            if ($exists) {
                $errors[] = [
                    'index' => $index,
                    'exercise_id' => $exerciseData['exercise_id'],
                    'day_number' => $exerciseData['day_number'],
                    'error' => 'Exercise already exists in this day'
                ];
                continue;
            }

            $planWeekExercise = FitnessPlanWeekExercise::create([
                'plan_week_id' => $validated['plan_week_id'],
                'exercise_id' => $exerciseData['exercise_id'],
                'day_number' => $exerciseData['day_number'],
                'order' => $exerciseData['order'],
            ]);

            $created[] = $planWeekExercise;
        }

        return response()->json([
            'success' => true,
            'message' => count($created) . ' exercise(s) added successfully',
            'data' => [
                'created' => FitnessPlanWeekExerciseResource::collection(collect($created)),
                'errors' => $errors
            ]
        ], 201);
    }

    /**
     * حذف كل تمارين يوم معين في أسبوع
     */
    public function destroyDay(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plan_week_id' => 'required|exists:fitness_plan_weeks,id',
            'day_number' => 'required|integer|min:1|max:7',
        ]);

        $deleted = FitnessPlanWeekExercise::where('plan_week_id', $validated['plan_week_id'])
            ->where('day_number', $validated['day_number'])
            ->delete();

        return response()->json([
            'success' => true,
            'message' => $deleted . ' exercise(s) deleted from day ' . $validated['day_number']
        ]);
    }

    /**
     * إعادة ترتيب التمارين في يوم معين
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'plan_week_id' => 'required|exists:fitness_plan_weeks,id',
            'day_number' => 'required|integer|min:1|max:7',
            'exercises' => 'required|array|min:1',
            'exercises.*.id' => 'required|exists:fitness_plan_week_exercises,id',
            'exercises.*.order' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->exercises as $exercise) {
                FitnessPlanWeekExercise::where('id', $exercise['id'])
                    ->where('plan_week_id', $request->plan_week_id)
                    ->where('day_number', $request->day_number)
                    ->update(['order' => $exercise['order']]);
            }

            DB::commit();

            // Get updated exercises
            $exercises = FitnessPlanWeekExercise::where('plan_week_id', $request->plan_week_id)
                ->where('day_number', $request->day_number)
                ->with(['exercise.category', 'planWeek'])
                ->orderBy('order')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'تم إعادة ترتيب التمارين بنجاح',
                'data' => $exercises,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إعادة الترتيب: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * نسخ تمارين يوم إلى يوم آخر
     */
    public function copyDay(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plan_week_id' => 'required|exists:fitness_plan_weeks,id',
            'from_day' => 'required|integer|min:1|max:7',
            'to_day' => 'required|integer|min:1|max:7|different:from_day',
        ]);

        // جلب تمارين اليوم المصدر
        $sourceExercises = FitnessPlanWeekExercise::where('plan_week_id', $validated['plan_week_id'])
            ->where('day_number', $validated['from_day'])
            ->orderBy('order')
            ->get();

        if ($sourceExercises->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No exercises found in source day'
            ], 404);
        }

        // حذف التمارين الموجودة في اليوم المستهدف
        FitnessPlanWeekExercise::where('plan_week_id', $validated['plan_week_id'])
            ->where('day_number', $validated['to_day'])
            ->delete();

        // نسخ التمارين
        $copied = [];
        foreach ($sourceExercises as $exercise) {
            $newExercise = FitnessPlanWeekExercise::create([
                'plan_week_id' => $validated['plan_week_id'],
                'exercise_id' => $exercise->exercise_id,
                'day_number' => $validated['to_day'],
                'order' => $exercise->order,
            ]);
            $copied[] = $newExercise;
        }

        return response()->json([
            'success' => true,
            'message' => count($copied) . ' exercise(s) copied successfully',
            'data' => FitnessPlanWeekExerciseResource::collection(collect($copied))
        ], 201);
    }
}
