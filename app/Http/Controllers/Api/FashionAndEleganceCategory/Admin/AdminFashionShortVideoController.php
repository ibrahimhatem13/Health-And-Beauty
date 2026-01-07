<?php

namespace App\Http\Controllers\Api\FashionAndEleganceCategory\Admin;

use App\Http\Controllers\Controller;

use App\Helpers\VideoHelper;
use App\Http\Requests\FashionAndEleganceCategory\ShortVideo\StoreFashionShortVideoRequest;
use App\Http\Requests\FashionAndEleganceCategory\ShortVideo\UpdateFashionShortVideoRequest;
use App\Http\Resources\FashionAndEleganceCategory\FashionShortVideoResource;
use App\Models\FashionAndEleganceCategory\FashionShortVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminFashionShortVideoController extends Controller
{
    public function index()
    {
        $videos = FashionShortVideo::orderBy('order')->paginate(20);
        return FashionShortVideoResource::collection($videos);
    }

    public function store(StoreFashionShortVideoRequest $request)
    {
        // رفع الفيديو
        $videoPath = $request->file('video')->store('Fashion/fashion_short_videos', 'public');
        $fullVideoPath = storage_path('app/public/' . $videoPath);

        // حساب مدة الفيديو تلقائياً
        $duration = VideoHelper::getVideoDuration($fullVideoPath);

        // رفع الصورة المصغرة
        $thumbnailPath = $request->file('thumbnail')->store('Fashion/fashion_short_videos/thumbnails', 'public');

        $video = FashionShortVideo::create([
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
            'data' => new FashionShortVideoResource($video),
        ], 201);
    }

    public function show($id)
    {
        $video = FashionShortVideo::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => new FashionShortVideoResource($video),
        ]);
    }

    public function update(UpdateFashionShortVideoRequest $request, $id)
    {
        $video = FashionShortVideo::findOrFail($id);

        // تحديث الفيديو
        if ($request->hasFile('video')) {
            if ($video->video_url) {
                Storage::disk('public')->delete($video->video_url);
            }

            $videoPath = $request->file('video')->store('Fashion/fashion_short_videos', 'public');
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
            $video->thumbnail = $request->file('thumbnail')->store('Fashion/fashion_short_videos/thumbnails', 'public');
        }

        $video->update($request->only(['title', 'order', 'is_active']));

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الفيديو بنجاح',
            'data' => new FashionShortVideoResource($video),
        ]);
    }

    public function destroy($id)
    {
        $video = FashionShortVideo::findOrFail($id);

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