<?php

namespace App\Http\Controllers\Api\FitnessCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\FitnessCategory\FitnessPlanResource;
use App\Http\Resources\FitnessCategory\FitnessUserPlanResource;
use App\Models\FitnessCategory\FitnessPlan;
use App\Models\FitnessCategory\FitnessUserExerciseVideoView;
use App\Models\FitnessCategory\FitnessUserPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FitnessPlanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = FitnessPlan::query();
        
        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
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
        
        $plans = $query->paginate(15);
        
        return response()->json([
            'success' => true,
            'data' => FitnessPlanResource::collection($plans),
            'meta' => [
                'current_page' => $plans->currentPage(),
                'last_page' => $plans->lastPage(),
                'per_page' => $plans->perPage(),
                'total' => $plans->total(),
            ]
        ]);
    }

    public function show(FitnessPlan $plan): JsonResponse
    {
        $plan->load(['weeks.exercises.exercise.category']);
        
        return response()->json([
            'success' => true,
            'data' => new FitnessPlanResource($plan)
        ]);
    }

    public function subscribe(Request $request, FitnessPlan $plan): JsonResponse
    {
        $user = auth()->user();
        
        // Check if already subscribed to an active plan
        $activePlan = $user->plans()->where('status', 'active')->first();
        
        if ($activePlan) {
            return response()->json([
                'success' => false,
                'message' => 'You already have an active plan. Please complete or pause it first.'
            ], 422);
        }
        
        $userPlan = FitnessUserPlan::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'start_date' => now(),
            'status' => 'active',
            'current_week' => 1,
        ]);
        
        $userPlan->load('plan');
        
        return response()->json([
            'success' => true,
            'message' => 'Successfully subscribed to plan',
            'data' => new FitnessUserPlanResource($userPlan)
        ], 201);
    }

    public function myPlans(): JsonResponse
    {
        $user = auth()->user();
        $plans = $user->plans()->with('plan')->latest()->paginate(15);
        
        return response()->json([
            'success' => true,
            'data' => FitnessUserPlanResource::collection($plans),
            'meta' => [
                'current_page' => $plans->currentPage(),
                'last_page' => $plans->lastPage(),
                'per_page' => $plans->perPage(),
                'total' => $plans->total(),
            ]
        ]);
    }

    public function getPlanProgress(FitnessUserPlan $userPlan): JsonResponse
    {
        if ($userPlan->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $userPlan->load('plan.weeks.exercises.exercise');
        
        $progress = [];
        
        foreach ($userPlan->plan->weeks as $week) {
            $weekProgress = [
                'week_number' => $week->week_number,
                'title' => $week->title,
                'total_exercises' => $week->exercises->count(),
                'completed_exercises' => 0,
                'exercises' => []
            ];
            
            foreach ($week->exercises as $planExercise) {
                $view = FitnessUserExerciseVideoView::where('user_id', auth()->id())
                    ->where('user_plan_id', $userPlan->id)
                    ->where('exercise_id', $planExercise->exercise_id)
                    ->where('week_number', $week->week_number)
                    ->where('day_number', $planExercise->day_number)
                    ->first();
                
                $isCompleted = $view && $view->is_completed;
                
                if ($isCompleted) {
                    $weekProgress['completed_exercises']++;
                }
                
                $weekProgress['exercises'][] = [
                    'exercise_id' => $planExercise->exercise_id,
                    'exercise_name' => $planExercise->exercise->name,
                    'day_number' => $planExercise->day_number,
                    'is_completed' => $isCompleted,
                    'watch_duration' => $view ? $view->watch_duration : 0,
                    'completed_at' => $isCompleted && $view ? $view->completed_at->format('Y-m-d H:i:s') : null,
                ];
            }
            
            $weekProgress['completion_percentage'] = $weekProgress['total_exercises'] > 0 
                ? round(($weekProgress['completed_exercises'] / $weekProgress['total_exercises']) * 100, 2)
                : 0;
            
            $progress[] = $weekProgress;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'plan_id' => $userPlan->plan_id,
                'plan_name' => $userPlan->plan->name,
                'current_week' => $userPlan->current_week,
                'status' => $userPlan->status,
                'weeks_progress' => $progress
            ]
        ]);
    }

    public function updatePlanStatus(Request $request, FitnessUserPlan $userPlan): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:active,completed,paused'
        ]);
        
        if ($userPlan->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }
        
        $userPlan->update(['status' => $request->status]);
        
        return response()->json([
            'success' => true,
            'message' => 'Plan status updated successfully',
            'data' => new FitnessUserPlanResource($userPlan)
        ]);
    }

    public function updateCurrentWeek(Request $request, FitnessUserPlan $userPlan): JsonResponse
    {
        $request->validate([
            'current_week' => 'required|integer|min:1'
        ]);
        
        if ($userPlan->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }
        
        $userPlan->update(['current_week' => $request->current_week]);
        
        return response()->json([
            'success' => true,
            'message' => 'Current week updated successfully',
            'data' => new FitnessUserPlanResource($userPlan)
        ]);
    }
}