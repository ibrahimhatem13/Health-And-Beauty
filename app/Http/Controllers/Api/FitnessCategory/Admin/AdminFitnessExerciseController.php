<?php

namespace App\Http\Controllers\Api\FitnessCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FitnessCategory\Exercise\StoreFitnessExerciseRequest;
use App\Http\Requests\FitnessCategory\Exercise\UpdateFitnessExerciseRequest;
use App\Http\Resources\FitnessCategory\FitnessExerciseResource;
use App\Models\FitnessCategory\FitnessExercise;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AdminFitnessExerciseController extends Controller
{
    public function index(): JsonResponse
    {
        $exercises = FitnessExercise::with('category')->latest()->paginate(15);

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

    public function store(StoreFitnessExerciseRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('fitness/exercises', 'public');
        }

        $exercise = FitnessExercise::create($data);
        $exercise->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Exercise created successfully',
            'data' => new FitnessExerciseResource($exercise)
        ], 201);
    }

    public function show(FitnessExercise $exercise): JsonResponse
    {
        $exercise->load('category');

        return response()->json([
            'success' => true,
            'data' => new FitnessExerciseResource($exercise)
        ]);
    }

    public function update(UpdateFitnessExerciseRequest $request, FitnessExercise $exercise): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($exercise->image) {
                Storage::disk('public')->delete($exercise->image);
            }
            $data['image'] = $request->file('image')->store('fitness/exercises', 'public');
        }
        $exercise->update($data);
        $exercise->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Exercise updated successfully',
            'data' => new FitnessExerciseResource($exercise)
        ]);
    }

    public function destroy(FitnessExercise $exercise): JsonResponse
    {
        if ($exercise->image) {
            Storage::disk('public')->delete($exercise->image);
        }

        $exercise->delete();

        return response()->json([
            'success' => true,
            'message' => 'Exercise deleted successfully'
        ]);
    }
}
