<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * عرض كل الـ Categories مع أول 10 فيديوهات من كل Category
     * GET /api/categories-with-videos
     */
    public function categoriesWithVideos(Request $request)
    {
        $userId = $request->user()->id;

        $categories = Category::with([
            'videos' => function ($query) use ($userId) {
                $query->with(['presenter', 'guests'])
                    - $query->withCount('likes')
                    ->withAvg('ratings', 'rating')
                    ->take(10);
            }
        ])->orderBy('order')->get();

        // إضافة بيانات اليوزر لكل فيديو
        $categories = $categories->map(function ($category) use ($userId) {
            $category->videos = $category->videos->map(function ($video) use ($userId) {
                $progress = $video->userProgress($userId);

                return [
                    'id' => $video->id,
                    'title' => $video->title,
                    'episode_number' => $video->episode_number,
                    'thumbnail' => $video->thumbnail ? asset('storage/' . $video->thumbnail) : null,
                    'duration' => $video->duration,
                    'views_count' => $video->views_count,
                    'likes_count' => $video->likes_count,
                    'average_rating' => round($video->ratings_avg_rating ?? 0, 2),
                    'presenter' => [
                        'id' => $video->presenter->id,
                        'name' => $video->presenter->name,
                        'title' => $video->presenter->title,
                        'image' => $video->presenter->image ? asset('storage/' . $video->presenter->image) : null,
                    ],
                    'user_progress' => $progress ? [
                        'watched_duration' => $progress->watched_duration,
                        'completed' => $progress->completed,
                        'percentage' => round(($progress->watched_duration / $video->duration) * 100, 2),
                    ] : null,
                ];
            });

            return $category;
        });

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    /**
     * عرض كل الـ Categories
     * GET /api/categories
     */
    public function index()
    {
        $categories = Category::orderBy('order')->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    /**
     * عرض فيديوهات Category معينة
     * GET /api/categories/{id}/videos
     */
    public function videos(Request $request, $id)
    {
        $userId = $request->user()->id;

        $category = Category::with([
            'videos' => function ($query) {
                $query->with(['presenter', 'guests'])
                    ->withCount(['likes', 'ratings']);
            }
        ])->findOrFail($id);

        $videos = $category->videos->map(function ($video) use ($userId) {
            $progress = $video->userProgress($userId);

            return [
                'id' => $video->id,
                'title' => $video->title,
                'episode_number' => $video->episode_number,
                'thumbnail' => $video->thumbnail ? asset('storage/' . $video->thumbnail) : null,
                'duration' => $video->duration,
                'views_count' => $video->views_count,
                'likes_count' => $video->likes_count,
                'average_rating' => $video->average_rating,
                'presenter' => [
                    'id' => $video->presenter->id,
                    'name' => $video->presenter->name,
                    'title' => $video->presenter->title,
                    'image' => $video->presenter->image ? asset('storage/' . $video->presenter->image) : null,
                ],
                'user_progress' => $progress ? [
                    'watched_duration' => $progress->watched_duration,
                    'completed' => $progress->completed,
                    'percentage' => round(($progress->watched_duration / $video->duration) * 100, 2),
                ] : null,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'category' => $category,
                'videos' => $videos,
            ],
        ]);
    }
}
