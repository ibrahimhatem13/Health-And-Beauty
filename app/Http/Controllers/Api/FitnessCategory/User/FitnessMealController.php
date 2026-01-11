<?php

namespace App\Http\Controllers\Api\FitnessCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\FitnessCategory\FitnessMealResource;
use App\Models\FitnessCategory\FitnessMeal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FitnessMealController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = FitnessMeal::with('category');
        
        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        // Filter by max calories
        if ($request->has('max_calories')) {
            $query->where('calories', '<=', $request->max_calories);
        }
        
        // Filter by max prep time
        if ($request->has('max_prep_time')) {
            $query->where('prep_time', '<=', $request->max_prep_time);
        }
        
        // Filter by tags
        if ($request->has('tags')) {
            $tags = is_array($request->tags) ? $request->tags : [$request->tags];
            foreach ($tags as $tag) {
                $query->whereJsonContains('tags', $tag);
            }
        }
        
        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }
        
        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        $meals = $query->paginate(15);
        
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

    public function show(FitnessMeal $meal): JsonResponse
    {
        $meal->load('category');
        
        return response()->json([
            'success' => true,
            'data' => new FitnessMealResource($meal)
        ]);
    }
}