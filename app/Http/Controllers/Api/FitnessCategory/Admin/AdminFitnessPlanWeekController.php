<?php

namespace App\Http\Controllers\Api\FitnessCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FitnessCategory\PlanWeek\StoreFitnessPlanWeekRequest;
use App\Http\Requests\FitnessCategory\PlanWeek\UpdateFitnessPlanWeekRequest;
use App\Http\Resources\FitnessCategory\FitnessPlanWeekResource;
use App\Models\FitnessCategory\FitnessPlanWeek;
use Illuminate\Http\JsonResponse;

class AdminFitnessPlanWeekController extends Controller
{
    public function index(): JsonResponse
    {
        $weeks = FitnessPlanWeek::with('plan')->latest()->paginate(15);
        
        return response()->json([
            'success' => true,
            'data' => FitnessPlanWeekResource::collection($weeks),
            'meta' => [
                'current_page' => $weeks->currentPage(),
                'last_page' => $weeks->lastPage(),
                'per_page' => $weeks->perPage(),
                'total' => $weeks->total(),
            ]
        ]);
    }

    public function store(StoreFitnessPlanWeekRequest $request): JsonResponse
    {
        $week = FitnessPlanWeek::create($request->validated());
        $week->load('plan');
        
        return response()->json([
            'success' => true,
            'message' => 'Plan week created successfully',
            'data' => new FitnessPlanWeekResource($week)
        ], 201);
    }

    public function show(FitnessPlanWeek $planWeek): JsonResponse
    {
        $planWeek->load(['plan', 'exercises.exercise.category']);
        
        return response()->json([
            'success' => true,
            'data' => new FitnessPlanWeekResource($planWeek)
        ]);
    }

    public function update(UpdateFitnessPlanWeekRequest $request, FitnessPlanWeek $planWeek): JsonResponse
    {
        $planWeek->update($request->validated());
        $planWeek->load('plan');
        
        return response()->json([
            'success' => true,
            'message' => 'Plan week updated successfully',
            'data' => new FitnessPlanWeekResource($planWeek)
        ]);
    }

    public function destroy(FitnessPlanWeek $planWeek): JsonResponse
    {
        $planWeek->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Plan week deleted successfully'
        ]);
    }
}