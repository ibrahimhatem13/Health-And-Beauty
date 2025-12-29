<?php

namespace App\Http\Controllers\Api\Episodes\User;

use App\Http\Controllers\Controller;
use App\Models\Episodes\UserVideoLike;
use App\Models\Episodes\Video;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    /**
     * عمل Like/Unlike للفيديو
     * POST /api/videos/{id}/like
     */
    public function toggleLike(Request $request, $id)
    {
        $userId = $request->user()->id;
        $video = Video::findOrFail($id);

        $like = UserVideoLike::where('user_id', $userId)
            ->where('video_id', $id)
            ->first();

        if ($like) {
            // إذا موجود، نشيله (Unlike)
            $like->delete();
            $video->decrement('likes_count');
            
            return response()->json([
                'success' => true,
                'message' => 'تم إزالة الإعجاب',
                'data' => [
                    'is_liked' => false,
                    'likes_count' => $video->likes_count,
                ],
            ]);
        } else {
            // إذا مش موجود، نضيفه (Like)
            UserVideoLike::create([
                'user_id' => $userId,
                'video_id' => $id,
            ]);
            $video->increment('likes_count');
            
            return response()->json([
                'success' => true,
                'message' => 'تم الإعجاب بالفيديو',
                'data' => [
                    'is_liked' => true,
                    'likes_count' => $video->likes_count,
                ],
            ]);
        }
    }
}