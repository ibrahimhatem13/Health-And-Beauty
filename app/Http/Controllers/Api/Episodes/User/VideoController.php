<?php

namespace App\Http\Controllers\Api\Episodes\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\Episodes\VideoDetailResource;
use App\Http\Resources\Episodes\VideoResource;
use App\Models\Episodes\Video;
use App\Models\Episodes\UserVideoProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helpers\VideoHelper;
use App\Http\Requests\Episodes\StoreVideoRequest;
use App\Http\Requests\Episodes\UpdateVideoRequest;
use App\Models\Episodes\Presenter;
use Illuminate\Support\Facades\DB;

class VideoController extends Controller
{
    /**
     * عرض كل الفيديوهات (Admin)
     * GET /api/videos
     */
    public function index(Request $request)
    {
        $query = Video::with(['category', 'presenter']);

        // فلترة بالـ Category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // البحث
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $videos = $query->orderBy('order')->get();

        return VideoResource::collection($videos);
    }
    /**
     * عرض تفاصيل فيديو معين
     * GET /api/videos/{id}
     */
    public function show(Request $request, $id)
    {
        $video = Video::with(['category', 'presenter', 'guests'])
            ->findOrFail($id);

        // زيادة عدد المشاهدات
        $video->increment('views_count');

        //الفيديوهات المقترحة 
        $suggestedVideos = Video::where('id', '!=', $video->id)
            ->with(['presenter', 'category'])
            ->orderBy('category_id')
            ->orderBy('order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'video' => new VideoDetailResource($video),
                'suggested_videos' => VideoResource::collection($suggestedVideos),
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

        $progress = UserVideoProgress::where('user_id', $userId)
            ->where('completed', false)
            ->orderBy('last_watched_at', 'desc')
            ->with(['video.presenter', 'video.category'])
            ->first();

        if (!$progress || !$progress->video) { // <- هنا اتأكدنا من وجود الفيديو
            return response()->json([
                'success' => true,
                'data' => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => new VideoResource($progress->video),
        ]);
    }
}
