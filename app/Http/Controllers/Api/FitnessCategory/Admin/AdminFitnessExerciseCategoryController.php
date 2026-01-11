<?php

namespace App\Http\Controllers\Api\FitnessCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FitnessCategory\ExerciseCategory\StoreFitnessExerciseCategoryRequest;
use App\Http\Requests\FitnessCategory\ExerciseCategory\UpdateFitnessExerciseCategoryRequest;
use App\Http\Resources\FitnessCategory\FitnessExerciseCategoryResource;
use App\Models\FitnessCategory\FitnessExerciseCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AdminFitnessExerciseCategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = FitnessExerciseCategory::withCount('exercises')->latest()->get();
        
        return response()->json([
            'success' => true,
            'data' => FitnessExerciseCategoryResource::collection($categories)
        ]);
    }

    public function store(StoreFitnessExerciseCategoryRequest $request): JsonResponse
    {
        $data = $request->validated();
        
        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('fitness/exercise-categories', 'public');
        }
        
        $category = FitnessExerciseCategory::create($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Exercise category created successfully',
            'data' => new FitnessExerciseCategoryResource($category)
        ], 201);
    }

    public function show(FitnessExerciseCategory $exerciseCategory): JsonResponse
    {
        $exerciseCategory->load('exercises');
        
        return response()->json([
            'success' => true,
            'data' => new FitnessExerciseCategoryResource($exerciseCategory)
        ]);
    }

    public function update(UpdateFitnessExerciseCategoryRequest $request, FitnessExerciseCategory $exerciseCategory): JsonResponse
    {
        $data = $request->validated();
        
        if ($request->hasFile('icon')) {
            if ($exerciseCategory->icon) {
                Storage::disk('public')->delete($exerciseCategory->icon);
            }
            $data['icon'] = $request->file('icon')->store('fitness/exercise-categories', 'public');
        }
        
        $exerciseCategory->update($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Exercise category updated successfully',
            'data' => new FitnessExerciseCategoryResource($exerciseCategory)
        ]);
    }

    public function destroy(FitnessExerciseCategory $exerciseCategory): JsonResponse
    {
        if ($exerciseCategory->icon) {
            Storage::disk('public')->delete($exerciseCategory->icon);
        }
        
        $exerciseCategory->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Exercise category deleted successfully'
        ]);
    }
}