<?php

namespace App\Http\Controllers\Api\FitnessCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FitnessCategory\MealCategory\StoreFitnessMealCategoryRequest;
use App\Http\Requests\FitnessCategory\MealCategory\UpdateFitnessMealCategoryRequest;
use App\Http\Resources\FitnessCategory\FitnessMealCategoryResource;
use App\Models\FitnessCategory\FitnessMealCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AdminFitnessMealCategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = FitnessMealCategory::withCount('meals')->latest()->get();
        
        return response()->json([
            'success' => true,
            'data' => FitnessMealCategoryResource::collection($categories)
        ]);
    }

    public function store(StoreFitnessMealCategoryRequest $request): JsonResponse
    {
        $data = $request->validated();
        
        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('fitness/meal-categories', 'public');
        }
        
        $category = FitnessMealCategory::create($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Meal category created successfully',
            'data' => new FitnessMealCategoryResource($category)
        ], 201);
    }

    public function show(FitnessMealCategory $mealCategory): JsonResponse
    {
        $mealCategory->load('meals');
        
        return response()->json([
            'success' => true,
            'data' => new FitnessMealCategoryResource($mealCategory)
        ]);
    }

    public function update(UpdateFitnessMealCategoryRequest $request, FitnessMealCategory $mealCategory): JsonResponse
    {
        $data = $request->validated();
        
        if ($request->hasFile('icon')) {
            if ($mealCategory->icon) {
                Storage::disk('public')->delete($mealCategory->icon);
            }
            $data['icon'] = $request->file('icon')->store('fitness/meal-categories', 'public');
        }
        
        $mealCategory->update($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Meal category updated successfully',
            'data' => new FitnessMealCategoryResource($mealCategory)
        ]);
    }

    public function destroy(FitnessMealCategory $mealCategory): JsonResponse
    {
        if ($mealCategory->icon) {
            Storage::disk('public')->delete($mealCategory->icon);
        }
        
        $mealCategory->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Meal category deleted successfully'
        ]);
    }
}