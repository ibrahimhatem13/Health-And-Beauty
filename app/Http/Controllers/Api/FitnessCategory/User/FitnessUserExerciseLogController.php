<?php

namespace App\Http\Controllers\Api\FitnessCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\FitnessCategory\FitnessUserExerciseLogResource;
use App\Models\FitnessCategory\FitnessUserExerciseLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FitnessUserExerciseLogController extends Controller
{
    public function index(): JsonResponse
    {
        $user = auth()->user();
        $logs = $user->exerciseLogs()
            ->with('exercise.category')
            ->latest('completed_at')
            ->paginate(15);
        
        return response()->json([
            'success' => true,
            'data' => FitnessUserExerciseLogResource::collection($logs),
            'meta' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
            ]
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'exercise_id' => 'required|exists:fitness_exercises,id',
            'completed_at' => 'required|date',
            'duration' => 'nullable|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        $validated['user_id'] = auth()->id();
        
        $log = FitnessUserExerciseLog::create($validated);
        $log->load('exercise.category');
        
        return response()->json([
            'success' => true,
            'message' => 'Exercise logged successfully',
            'data' => new FitnessUserExerciseLogResource($log)
        ], 201);
    }

    public function show(FitnessUserExerciseLog $exerciseLog): JsonResponse
    {
        if ($exerciseLog->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }
        
        $exerciseLog->load('exercise.category');
        
        return response()->json([
            'success' => true,
            'data' => new FitnessUserExerciseLogResource($exerciseLog)
        ]);
    }

    public function update(Request $request, FitnessUserExerciseLog $exerciseLog): JsonResponse
    {
        if ($exerciseLog->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }
        
        $validated = $request->validate([
            'completed_at' => 'sometimes|date',
            'duration' => 'nullable|integer|min:1',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        $exerciseLog->update($validated);
        $exerciseLog->load('exercise.category');
        
        return response()->json([
            'success' => true,
            'message' => 'Exercise log updated successfully',
            'data' => new FitnessUserExerciseLogResource($exerciseLog)
        ]);
    }

    public function destroy(FitnessUserExerciseLog $exerciseLog): JsonResponse
    {
        if ($exerciseLog->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }
        
        $exerciseLog->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Exercise log deleted successfully'
        ]);
    }
}