<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    /**
     * عرض تفاصيل فيديو معين
     * GET /api/videos/{id}
     */
    public function show(Request $request, $id)
    {
        $userId = $request->user()->id;
        
        $video = Video::with(['category', 'presenter', 'guests'])
            ->withCount(['likes', 'ratings'])
            ->findOrFail($id);

        // زيادة عدد المشاهدات
        $video->increment('views_count');

        $progress = $video->userProgress($userId);
        
        // الفيديوهات المقترحة من نفس الـ Category
        $suggestedVideos = Video::where('category_id', $video->category_id)
            ->where('id', '!=', $video->id)
            ->with(['presenter'])
            ->take(4)
            ->get()
            ->map(function ($v) use ($userId) {
                $prog = $v->userProgress($userId);
                return [
                    'id' => $v->id,
                    'title' => $v->title,
                    'episode_number' => $v->episode_number,
                    'thumbnail' => $v->thumbnail ? asset('storage/' . $v->thumbnail) : null,
                    'duration' => $v->duration,
                    'views_count' => $v->views_count,
                    'average_rating' => $v->average_rating,
                    'presenter' => [
                        'name' => $v->presenter->name,
                    ],
                    'user_progress' => $prog ? [
                        'percentage' => round(($prog->watched_duration / $v->duration) * 100, 2),
                    ] : null,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $video->id,
                'title' => $video->title,
                'episode_number' => $video->episode_number,
                'description' => $video->description,
                'video_url' => $video->video_url ? asset('storage/' . $video->video_url) : null,
                'thumbnail' => $video->thumbnail ? asset('storage/' . $video->thumbnail) : null,
                'duration' => $video->duration,
                'views_count' => $video->views_count,
                'likes_count' => $video->likes_count,
                'average_rating' => $video->average_rating,
                'category' => [
                    'id' => $video->category->id,
                    'name' => $video->category->name,
                ],
                'presenter' => [
                    'id' => $video->presenter->id,
                    'name' => $video->presenter->name,
                    'title' => $video->presenter->title,
                    'image' => $video->presenter->image ? asset('storage/' . $video->presenter->image) : null,
                    'bio' => $video->presenter->bio,
                ],
                'guests' => $video->guests->map(function ($guest) {
                    return [
                        'id' => $guest->id,
                        'name' => $guest->name,
                        'title' => $guest->title,
                        'image' => $guest->image ? asset('storage/' . $guest->image) : null,
                    ];
                }),
                'user_data' => [
                    'is_liked' => $video->isLikedBy($userId),
                    'user_rating' => $video->userRating($userId),
                    'progress' => $progress ? [
                        'watched_duration' => $progress->watched_duration,
                        'completed' => $progress->completed,
                        'percentage' => round(($progress->watched_duration / $video->duration) * 100, 2),
                    ] : null,
                ],
                'suggested_videos' => $suggestedVideos,
            ],
        ]);
    }

    /**
     * جلب آخر فيديو تم بدء مشاهدته (للاستكمال)
     * GET /api/videos/continue-watching
     */
    public function continueWatching(Request $request)
    {
        $userId = $request->user()->id;

        $progress = \App\Models\UserVideoProgress::where('user_id', $userId)
            ->where('completed', false)
            ->orderBy('last_watched_at', 'desc')
            ->with(['video.presenter', 'video.category'])
            ->first();

        if (!$progress) {
            return response()->json([
                'success' => true,
                'data' => null,
            ]);
        }

        $video = $progress->video;

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $video->id,
                'title' => $video->title,
                'episode_number' => $video->episode_number,
                'thumbnail' => $video->thumbnail ? asset('storage/' . $video->thumbnail) : null,
                'duration' => $video->duration,
                'category' => [
                    'name' => $video->category->name,
                ],
                'presenter' => [
                    'name' => $video->presenter->name,
                ],
                'progress' => [
                    'watched_duration' => $progress->watched_duration,
                    'percentage' => round(($progress->watched_duration / $video->duration) * 100, 2),
                ],
            ],
        ]);
    }
}