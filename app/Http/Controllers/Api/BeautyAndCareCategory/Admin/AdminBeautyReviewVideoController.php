<?php

namespace App\Http\Controllers\Api\BeautyAndCareCategory\Admin;

use App\Http\Controllers\Controller;

use App\Helpers\VideoHelper;
use App\Http\Requests\BeautyAndCareCategory\ReviewVideo\StoreReviewVideoRequest;
use App\Http\Requests\BeautyAndCareCategory\ReviewVideo\UpdateReviewVideoRequest;
use App\Http\Resources\BeautyAndCareCategory\ReviewVideoResource;
use App\Models\BeautyAndCareCategory\ReviewVideo;
use Illuminate\Support\Facades\Storage;

class AdminBeautyReviewVideoController extends Controller
{
    public function index()
    {
        $videos = ReviewVideo::orderBy('order')->paginate(20);
        return ReviewVideoResource::collection($videos);
    }

    public function store(StoreReviewVideoRequest $request)
    {
        // رفع الفيديو
        $videoPath = $request->file('video')->store('beauty/review_videos', 'public');
        $fullVideoPath = storage_path('app/public/' . $videoPath);

        // حساب مدة الفيديو تلقائياً
        $duration = VideoHelper::getVideoDuration($fullVideoPath);

        // رفع الصورة المصغرة
        $thumbnailPath = $request->file('thumbnail')->store('beauty/review_videos/thumbnails', 'public');

        $video = ReviewVideo::create([
            'title' => $request->title,
            'video_url' => $videoPath,
            'thumbnail' => $thumbnailPath,
            'duration' => $duration,
            'order' => $request->order ?? 0,
            'is_active' => $request->is_active ?? true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة الفيديو بنجاح',
            'data' => new ReviewVideoResource($video),
        ], 201);
    }

    public function show($id)
    {
        $video = ReviewVideo::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => new ReviewVideoResource($video),
        ]);
    }

    public function update(UpdateReviewVideoRequest $request, $id)
    {
        $video = ReviewVideo::findOrFail($id);

        // تحديث الفيديو
        if ($request->hasFile('video')) {
            if ($video->video_url) {
                Storage::disk('public')->delete($video->video_url);
            }

            $videoPath = $request->file('video')->store('beauty/review_videos', 'public');
            $fullVideoPath = storage_path('app/public/' . $videoPath);
            $duration = VideoHelper::getVideoDuration($fullVideoPath);

            $video->video_url = $videoPath;
            $video->duration = $duration;
        }

        // تحديث الصورة المصغرة
        if ($request->hasFile('thumbnail')) {
            if ($video->thumbnail) {
                Storage::disk('public')->delete($video->thumbnail);
            }
            $video->thumbnail = $request->file('thumbnail')->store('beauty/review_videos/thumbnails', 'public');
        }

        $video->update($request->only(['title', 'order', 'is_active']));

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الفيديو بنجاح',
            'data' => new ReviewVideoResource($video),
        ]);
    }

    public function destroy($id)
    {
        $video = ReviewVideo::findOrFail($id);

        if ($video->video_url) {
            Storage::disk('public')->delete($video->video_url);
        }
        if ($video->thumbnail) {
            Storage::disk('public')->delete($video->thumbnail);
        }

        $video->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الفيديو بنجاح',
        ]);
    }
}