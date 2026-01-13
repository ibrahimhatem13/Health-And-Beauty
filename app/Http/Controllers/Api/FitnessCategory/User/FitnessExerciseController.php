<?php

namespace App\Http\Controllers\Api\FitnessCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\FitnessCategory\FitnessExerciseResource;
use App\Models\FitnessCategory\FitnessExercise;
use App\Models\FitnessCategory\FitnessUserExerciseVideoView;
use App\Models\FitnessCategory\FitnessUserPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FitnessExerciseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = FitnessExercise::with('category');

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by level
        if ($request->has('level')) {
            $query->where('level', $request->level);
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $exercises = $query->paginate(15);

        return response()->json([
            'success' => true,
            'data' => FitnessExerciseResource::collection($exercises),
            'meta' => [
                'current_page' => $exercises->currentPage(),
                'last_page' => $exercises->lastPage(),
                'per_page' => $exercises->perPage(),
                'total' => $exercises->total(),
            ]
        ]);
    }

    public function show(FitnessExercise $exercise): JsonResponse
    {
        $exercise->load('category');

        return response()->json([
            'success' => true,
            'data' => new FitnessExerciseResource($exercise)
        ]);
    }

    /**
     * تسجيل بداية مشاهدة الفيديو
     */
    public function startWatching(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'exercise_id' => 'required|exists:fitness_exercises,id',
            'user_plan_id' => 'nullable|exists:fitness_user_plans,id',
            'week_number' => 'nullable|integer|min:1',
            'day_number' => 'nullable|integer|min:1',
        ]);

        $userId = auth()->id();

        // التحقق من أن الخطة تخص المستخدم
        if (isset($validated['user_plan_id'])) {
            $userPlan = FitnessUserPlan::where('id', $validated['user_plan_id'])
                ->where('user_id', $userId)
                ->first();

            if (!$userPlan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Plan not found or does not belong to you'
                ], 404);
            }
        }

        $view = FitnessUserExerciseVideoView::firstOrCreate(
            [
                'user_id' => $userId,
                'exercise_id' => $validated['exercise_id'],
                'user_plan_id' => $validated['user_plan_id'] ?? null,
                'week_number' => $validated['week_number'] ?? null,
                'day_number' => $validated['day_number'] ?? null,
            ],
            [
                'is_completed' => false,
                'watch_duration' => 0,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Video tracking started',
            'data' => [
                'view_id' => $view->id,
                'exercise' => FitnessExercise::find($validated['exercise_id'])->only(['id', 'name', 'video_duration'])
            ]
        ]);
    }

    /**
     * تحديث تقدم المشاهدة
     */
    public function updateProgress(Request $request, FitnessUserExerciseVideoView $view): JsonResponse
    {
        if ($view->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validated = $request->validate([
            'watch_duration' => 'required|integer|min:0',
        ]);

        // جلب التمرين لمعرفة مدة الفيديو
        $exercise = FitnessExercise::find($view->exercise_id);

        if (!$exercise || !$exercise->video_duration) {
            return response()->json([
                'success' => false,
                'message' => 'Exercise video duration not found'
            ], 404);
        }

        $watchDuration = $validated['watch_duration'];
        $videoDuration = $exercise->video_duration;

        // التحقق من أن watch_duration لا يتجاوز video_duration
        if ($watchDuration > $videoDuration) {
            $watchDuration = $videoDuration;
        }

        // حساب نسبة المشاهدة
        $watchPercentage = ($watchDuration / $videoDuration) * 100;

        // إذا شاهد 90% أو أكثر، يعتبر completed
        $isCompleted = $watchPercentage >= 90;

        $updateData = [
            'watch_duration' => $watchDuration
        ];

        // إذا وصل للـ completion ولم يكن مكتمل من قبل
        if ($isCompleted && !$view->is_completed) {
            $updateData['is_completed'] = true;
            $updateData['completed_at'] = now();

            // تحديث التقدم في الخطة
            if ($view->user_plan_id) {
                $this->updatePlanProgress($view->user_plan_id, auth()->id());
            }
        }

        $view->update($updateData);

        return response()->json([
            'success' => true,
            'message' => $isCompleted ? 'Video completed successfully' : 'Progress updated',
            'data' => [
                'watch_duration' => $view->watch_duration,
                'video_duration' => $videoDuration,
                'watch_percentage' => round($watchPercentage, 2),
                'is_completed' => $view->is_completed,
                'completed_at' => $view->completed_at ? $view->completed_at->format('Y-m-d H:i:s') : null
            ]
        ]);
    }

    /**
     * تسجيل إتمام مشاهدة الفيديو
     */
    public function completeWatching(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'exercise_id' => 'required|exists:fitness_exercises,id',
            'user_plan_id' => 'nullable|exists:fitness_user_plans,id',
            'week_number' => 'nullable|integer|min:1',
            'day_number' => 'nullable|integer|min:1',
            'watch_duration' => 'required|integer|min:0',
        ]);

        $userId = auth()->id();

        // جلب التمرين
        $exercise = FitnessExercise::find($validated['exercise_id']);

        if (!$exercise || !$exercise->video_duration) {
            return response()->json([
                'success' => false,
                'message' => 'Exercise video duration not found'
            ], 404);
        }

        $watchDuration = $validated['watch_duration'];
        $videoDuration = $exercise->video_duration;

        // التحقق من أن watch_duration لا يتجاوز video_duration
        if ($watchDuration > $videoDuration) {
            $watchDuration = $videoDuration;
        }

        // حساب نسبة المشاهدة
        $watchPercentage = ($watchDuration / $videoDuration) * 100;

        // يجب أن يكون شاهد 90% على الأقل
        if ($watchPercentage < 90) {
            return response()->json([
                'success' => false,
                'message' => 'You must watch at least 90% of the video to complete it',
                'data' => [
                    'watch_duration' => $watchDuration,
                    'video_duration' => $videoDuration,
                    'watch_percentage' => round($watchPercentage, 2),
                    'required_percentage' => 90
                ]
            ], 422);
        }

        $view = FitnessUserExerciseVideoView::where('user_id', $userId)
            ->where('exercise_id', $validated['exercise_id'])
            ->where('user_plan_id', $validated['user_plan_id'] ?? null)
            ->where('week_number', $validated['week_number'] ?? null)
            ->where('day_number', $validated['day_number'] ?? null)
            ->first();

        if (!$view) {
            $view = FitnessUserExerciseVideoView::create([
                'user_id' => $userId,
                'exercise_id' => $validated['exercise_id'],
                'user_plan_id' => $validated['user_plan_id'] ?? null,
                'week_number' => $validated['week_number'] ?? null,
                'day_number' => $validated['day_number'] ?? null,
                'watch_duration' => $watchDuration,
                'is_completed' => true,
                'completed_at' => now(),
            ]);
        } else {
            $view->update([
                'watch_duration' => $watchDuration,
                'is_completed' => true,
                'completed_at' => now(),
            ]);
        }

        // تحديث التقدم في الخطة
        if ($validated['user_plan_id']) {
            $this->updatePlanProgress($validated['user_plan_id'], $userId);
        }

        return response()->json([
            'success' => true,
            'message' => 'Video completed successfully',
            'data' => [
                'is_completed' => true,
                'watch_duration' => $view->watch_duration,
                'video_duration' => $videoDuration,
                'watch_percentage' => round($watchPercentage, 2),
                'completed_at' => $view->completed_at->format('Y-m-d H:i:s')
            ]
        ]);
    }

    /**
     * تحديث التقدم في الخطة تلقائياً
     */
    private function updatePlanProgress($userPlanId, $userId)
    {
        $userPlan = FitnessUserPlan::with('plan.weeks.exercises')->find($userPlanId);

        if (!$userPlan || $userPlan->user_id !== $userId) {
            return;
        }

        // حساب عدد الفيديوهات المكتملة في كل أسبوع
        foreach ($userPlan->plan->weeks as $week) {
            $totalExercises = $week->exercises->count();

            if ($totalExercises == 0) continue;

            $completedExercises = FitnessUserExerciseVideoView::where('user_id', $userId)
                ->where('user_plan_id', $userPlanId)
                ->where('week_number', $week->week_number)
                ->where('is_completed', true)
                ->count();

            // إذا أكمل كل تمارين الأسبوع، انتقل للأسبوع التالي
            if ($completedExercises >= $totalExercises && $userPlan->current_week == $week->week_number) {
                if ($week->week_number < $userPlan->plan->duration_weeks) {
                    $userPlan->update(['current_week' => $week->week_number + 1]);
                } else {
                    // أكمل كل الأسابيع
                    $userPlan->update([
                        'status' => 'completed',
                        'current_week' => $week->week_number
                    ]);
                }
                break;
            }
        }
    }

    /**
     * الحصول على تفاصيل تتبع فيديو معين
     */
    public function getVideoStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'exercise_id' => 'required|exists:fitness_exercises,id',
            'user_plan_id' => 'nullable|exists:fitness_user_plans,id',
            'week_number' => 'nullable|integer|min:1',
            'day_number' => 'nullable|integer|min:1',
        ]);

        $userId = auth()->id();

        $exercise = FitnessExercise::find($validated['exercise_id']);

        if (!$exercise) {
            return response()->json([
                'success' => false,
                'message' => 'Exercise not found'
            ], 404);
        }

        $view = FitnessUserExerciseVideoView::where('user_id', $userId)
            ->where('exercise_id', $validated['exercise_id'])
            ->where('user_plan_id', $validated['user_plan_id'] ?? null)
            ->where('week_number', $validated['week_number'] ?? null)
            ->where('day_number', $validated['day_number'] ?? null)
            ->first();

        $watchDuration = $view ? $view->watch_duration : 0;
        $videoDuration = $exercise->video_duration ?? 0;
        $watchPercentage = $videoDuration > 0 ? ($watchDuration / $videoDuration) * 100 : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'exercise_id' => $exercise->id,
                'exercise_name' => $exercise->name,
                'video_duration' => $videoDuration,
                'watch_duration' => $watchDuration,
                'watch_percentage' => round($watchPercentage, 2),
                'is_completed' => $view ? $view->is_completed : false,
                'completed_at' => $view && $view->completed_at ? $view->completed_at->format('Y-m-d H:i:s') : null,
                'can_complete' => $watchPercentage >= 90
            ]
        ]);
    }
}
