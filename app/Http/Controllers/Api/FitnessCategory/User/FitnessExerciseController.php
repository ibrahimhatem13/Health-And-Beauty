<?php

namespace App\Http\Controllers\Api\FitnessCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\FitnessCategory\FitnessExerciseResource;
use App\Models\FitnessCategory\FitnessExercise;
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
}