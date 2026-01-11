<?php

namespace App\Http\Controllers\Api\FitnessCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FitnessCategory\Plan\StoreFitnessPlanRequest;
use App\Http\Requests\FitnessCategory\Plan\UpdateFitnessPlanRequest;
use App\Http\Resources\FitnessCategory\FitnessPlanResource;
use App\Models\FitnessCategory\FitnessPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AdminFitnessPlanController extends Controller
{
    public function index(): JsonResponse
    {
        $plans = FitnessPlan::latest()->paginate(15);
        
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

    public function store(StoreFitnessPlanRequest $request): JsonResponse
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('fitness/plans', 'public');
        }
        
        $plan = FitnessPlan::create($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Plan created successfully',
            'data' => new FitnessPlanResource($plan)
        ], 201);
    }

    public function show(FitnessPlan $plan): JsonResponse
    {
        $plan->load(['weeks.exercises.exercise.category']);
        
        return response()->json([
            'success' => true,
            'data' => new FitnessPlanResource($plan)
        ]);
    }

    public function update(UpdateFitnessPlanRequest $request, FitnessPlan $plan): JsonResponse
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            if ($plan->image) {
                Storage::disk('public')->delete($plan->image);
            }
            $data['image'] = $request->file('image')->store('fitness/plans', 'public');
        }
        
        $plan->update($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Plan updated successfully',
            'data' => new FitnessPlanResource($plan)
        ]);
    }

    public function destroy(FitnessPlan $plan): JsonResponse
    {
        if ($plan->image) {
            Storage::disk('public')->delete($plan->image);
        }
        
        $plan->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Plan deleted successfully'
        ]);
    }
}