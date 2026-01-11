<?php

namespace App\Http\Controllers\Api\FitnessCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\FitnessCategory\FitnessClubResource;
use App\Models\FitnessCategory\FitnessClub;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FitnessClubController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = FitnessClub::query();
        
        // Search by name or location
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }
        
        // Filter by rating
        if ($request->has('min_rating')) {
            $query->where('rating', '>=', $request->min_rating);
        }
        
        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        $clubs = $query->paginate(15);
        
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

    public function show(FitnessClub $club): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new FitnessClubResource($club)
        ]);
    }

    public function toggleFavorite(FitnessClub $club): JsonResponse
    {
        $user = auth()->user();
        
        if ($user->favoriteClubs()->where('club_id', $club->id)->exists()) {
            $user->favoriteClubs()->detach($club->id);
            $message = 'Club removed from favorites';
            $isFavorited = false;
        } else {
            $user->favoriteClubs()->attach($club->id);
            $message = 'Club added to favorites';
            $isFavorited = true;
        }
        
        return response()->json([
            'success' => true,
            'message' => $message,
            'is_favorited' => $isFavorited
        ]);
    }

    public function favorites(): JsonResponse
    {
        $user = auth()->user();
        $favorites = $user->favoriteClubs()->latest('fitness_user_favorite_clubs.created_at')->paginate(15);
        
        return response()->json([
            'success' => true,
            'data' => FitnessClubResource::collection($favorites),
            'meta' => [
                'current_page' => $favorites->currentPage(),
                'last_page' => $favorites->lastPage(),
                'per_page' => $favorites->perPage(),
                'total' => $favorites->total(),
            ]
        ]);
    }
}