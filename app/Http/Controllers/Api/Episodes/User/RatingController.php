<?php

namespace App\Http\Controllers\Api\Episodes\User;

use App\Http\Controllers\Controller;
use App\Models\Episodes\UserVideoRating;
use App\Models\Episodes\Video;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    /**
     * إضافة/تعديل التقييم للفيديو
     * POST /api/videos/{id}/rate
     */
    public function rateVideo(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $userId = $request->user()->id;
        $video = Video::findOrFail($id);

        $rating = UserVideoRating::updateOrCreate(
            [
                'user_id' => $userId,
                'video_id' => $id,
            ],
            [
                'rating' => $request->rating,
            ]
        );

        // إعادة حساب متوسط التقييم
        $averageRating = UserVideoRating::where('video_id', $id)
            ->avg('rating');
        
        $video->update([
            'average_rating' => round($averageRating, 1),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تقييم الفيديو بنجاح',
            'data' => [
                'user_rating' => $rating->rating,
                'average_rating' => $video->average_rating,
            ],
        ]);
    }

    /**
     * جلب تقييم اليوزر للفيديو
     * GET /api/videos/{id}/rating
     */
    public function getUserRating(Request $request, $id)
    {
        $userId = $request->user()->id;
        $video = Video::findOrFail($id);

        $rating = UserVideoRating::where('user_id', $userId)
            ->where('video_id', $id)
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'user_rating' => $rating ? $rating->rating : null,
                'average_rating' => $video->average_rating,
            ],
        ]);
    }
}