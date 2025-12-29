<?php

namespace App\Http\Resources\Episodes;

use App\Http\Resources\Episodes\CategoryResource;
use App\Http\Resources\Episodes\PresenterResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VideoDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $userId = $request->user()?->id;
        $progress = $userId ? $this->userProgress($userId) : null;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'episode_number' => $this->episode_number,
            'description' => $this->description,
            'video_url' => $this->video_url ? asset('storage/' . $this->video_url) : null,
            'thumbnail' => $this->thumbnail ? asset('storage/' . $this->thumbnail) : null,
            'duration' => $this->duration,
            'views_count' => $this->views_count,
            'likes_count' => $this->likes_count,
            'average_rating' => $this->average_rating,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'presenter' => new PresenterResource($this->whenLoaded('presenter')),
            'guests' => PresenterResource::collection($this->guests ?? []),
            'user_data' => $userId ? [
                'is_liked' => $this->isLikedBy($userId),
                'user_rating' => $this->userRating($userId),
                'progress' => $progress ? [
                    'watched_duration' => $progress->watched_duration,
                    'completed' => $progress->completed,
                    'percentage' => round(($progress->watched_duration / $this->duration) * 100, 2),
                ] : null,
            ] : null,
        ];
    }
}