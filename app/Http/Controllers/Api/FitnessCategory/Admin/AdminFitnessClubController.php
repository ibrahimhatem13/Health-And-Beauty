<?php

namespace App\Http\Controllers\Api\FitnessCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FitnessCategory\Club\StoreFitnessClubRequest;
use App\Http\Requests\FitnessCategory\Club\UpdateFitnessClubRequest;
use App\Http\Resources\FitnessCategory\FitnessClubResource;
use App\Models\FitnessCategory\FitnessClub;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AdminFitnessClubController extends Controller
{
    public function index(): JsonResponse
    {
        $clubs = FitnessClub::latest()->paginate(15);
        
        return response()->json([
            'success' => true,
            'data' => FitnessClubResource::collection($clubs),
            'meta' => [
                'current_page' => $clubs->currentPage(),
                'last_page' => $clubs->lastPage(),
                'per_page' => $clubs->perPage(),
                'total' => $clubs->total(),
            ]
        ]);
    }

    public function store(StoreFitnessClubRequest $request): JsonResponse
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('fitness/clubs', 'public');
        }
        
        $club = FitnessClub::create($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Club created successfully',
            'data' => new FitnessClubResource($club)
        ], 201);
    }

    public function show(FitnessClub $club): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new FitnessClubResource($club)
        ]);
    }

    public function update(UpdateFitnessClubRequest $request, FitnessClub $club): JsonResponse
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            if ($club->image) {
                Storage::disk('public')->delete($club->image);
            }
            $data['image'] = $request->file('image')->store('fitness/clubs', 'public');
        }
        
        $club->update($data);
        
        return response()->json([
            'success' => true,
            'message' => 'Club updated successfully',
            'data' => new FitnessClubResource($club)
        ]);
    }

    public function destroy(FitnessClub $club): JsonResponse
    {
        if ($club->image) {
            Storage::disk('public')->delete($club->image);
        }
        
        $club->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Club deleted successfully'
        ]);
    }
}