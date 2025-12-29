<?php

namespace App\Http\Controllers\Api\Episodes\User;

use App\Http\Controllers\Controller;
use App\Models\Episodes\UserVideoProgress;
use App\Models\Episodes\Video;
use Illuminate\Http\Request;

class ProgressController extends Controller
{
    /**
     * حفظ/تحديث تقدم المشاهدة
     * POST /api/videos/{id}/progress
     */
    public function updateProgress(Request $request, $id)
    {
        $request->validate([
            'watched_duration' => 'required|integer|min:0',
        ]);

        $userId = $request->user()->id;
        $video = Video::findOrFail($id);

        $watchedDuration = $request->watched_duration;
        
        // حساب إذا الفيديو مكتمل (لو وصل 95% أو أكتر)
        $completed = ($watchedDuration / $video->duration) >= 0.95;

        $progress = UserVideoProgress::updateOrCreate(
            [
                'user_id' => $userId,
                'video_id' => $id,
            ],
            [
                'watched_duration' => $watchedDuration,
                'completed' => $completed,
                'last_watched_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'تم حفظ التقدم بنجاح',
            'data' => [
                'watched_duration' => $progress->watched_duration,
                'completed' => $progress->completed,
                'percentage' => round(($progress->watched_duration / $video->duration) * 100, 2),
            ],
        ]);
    }

    /**
     * جلب تقدم المشاهدة لفيديو معين
     * GET /api/videos/{id}/progress
     */
    public function getProgress(Request $request, $id)
    {
        $userId = $request->user()->id;
        $video = Video::findOrFail($id);

        $progress = UserVideoProgress::where('user_id', $userId)
            ->where('video_id', $id)
            ->first();

        if (!$progress) {
            return response()->json([
                'success' => true,
                'data' => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'watched_duration' => $progress->watched_duration,
                'completed' => $progress->completed,
                'percentage' => round(($progress->watched_duration / $video->duration) * 100, 2),
                'last_watched_at' => $progress->last_watched_at,
            ],
        ]);
    }
}