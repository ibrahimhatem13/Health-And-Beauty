<?php

namespace App\Http\Controllers\Api\FitnessCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FitnessCategory\Meal\StoreFitnessMealRequest;
use App\Http\Requests\FitnessCategory\Meal\UpdateFitnessMealRequest;
use App\Http\Resources\FitnessCategory\FitnessMealResource;
use App\Models\FitnessCategory\FitnessMeal;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AdminFitnessMealController extends Controller
{
    public function index(): JsonResponse
    {
        $meals = FitnessMeal::with('category')->latest()->paginate(15);
        
        return response()->json([
            'success' => true,
            'data' => FitnessMealResource::collection($meals),
            'meta' => [
                'current_page' => $meals->currentPage(),
                'last_page' => $meals->lastPage(),
                'per_page' => $meals->perPage(),
                'total' => $meals->total(),
            ]
        ]);
    }

    public function store(StoreFitnessMealRequest $request): JsonResponse
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('fitness/meals', 'public');
        }
        
        $meal = FitnessMeal::create($data);
        $meal->load('category');
        
        return response()->json([
            'success' => true,
            'message' => 'Meal created successfully',
            'data' => new FitnessMealResource($meal)
        ], 201);
    }

    public function show(FitnessMeal $meal): JsonResponse
    {
        $meal->load('category');
        
        return response()->json([
            'success' => true,
            'data' => new FitnessMealResource($meal)
        ]);
    }

    public function update(UpdateFitnessMealRequest $request, FitnessMeal $meal): JsonResponse
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            if ($meal->image) {
                Storage::disk('public')->delete($meal->image);
            }
            $data['image'] = $request->file('image')->store('fitness/meals', 'public');
        }
        
        $meal->update($data);
        $meal->load('category');
        
        return response()->json([
            'success' => true,
            'message' => 'Meal updated successfully',
            'data' => new FitnessMealResource($meal)
        ]);
    }

    public function destroy(FitnessMeal $meal): JsonResponse
    {
        if ($meal->image) {
            Storage::disk('public')->delete($meal->image);
        }
        
        $meal->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Meal deleted successfully'
        ]);
    }
}