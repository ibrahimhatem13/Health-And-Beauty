<?php

namespace App\Http\Controllers\Api\episodes;

use App\Http\Controllers\Controller;
use App\Http\Resources\episodes\VideoDetailResource;
use App\Http\Resources\episodes\VideoResource;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helpers\VideoHelper;

class VideoController extends Controller
{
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

        // الفيديوهات المقترحة من نفس الـ Category
        $suggestedVideos = Video::where('category_id', $video->category_id)
            ->where('id', '!=', $video->id)
            ->with(['presenter'])
            ->take(4)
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

        $progress = \App\Models\UserVideoProgress::where('user_id', $userId)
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

    // ==================== ADMIN CRUD ====================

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

        $videos = $query->orderBy('order')->paginate(20);

        return VideoResource::collection($videos);
    }

    /**
     * إنشاء فيديو جديد مع المقدم والضيوف (Admin)
     * POST /api/videos
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'presenter_id' => 'required|exists:presenters,id',
            'title' => 'required|string|max:255',
            'episode_number' => 'required|integer',
            'description' => 'nullable|string',
            'video' => 'required|file|mimes:mp4,mov,avi,wmv|max:512000', // 500MB max
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:5120', // 5MB max
            'guests' => 'nullable|array',
            'guests.*' => 'exists:presenters,id',
            'order' => 'nullable|integer',
        ]);

        // رفع الفيديو
        $videoPath = $request->file('video')->store('videos', 'public');
        $fullVideoPath = storage_path('app/public/' . $videoPath);

        // حساب مدة الفيديو تلقائياً
        $duration = VideoHelper::getVideoDuration($fullVideoPath);

        // رفع الصورة المصغرة
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        // إنشاء الفيديو
        $video = Video::create([
            'category_id' => $request->category_id,
            'presenter_id' => $request->presenter_id,
            'title' => $request->title,
            'episode_number' => $request->episode_number,
            'description' => $request->description,
            'video_url' => $videoPath,
            'thumbnail' => $thumbnailPath,
            'duration' => $duration,
            'order' => $request->order ?? 0,
        ]);

        // إضافة الضيوف
        if ($request->has('guests') && !empty($request->guests)) {
            $video->guests()->attach($request->guests);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة الفيديو بنجاح',
            'data' => new VideoDetailResource($video->load(['category', 'presenter', 'guests'])),
        ], 201);
    }

    /**
     * تحديث فيديو (Admin)
     * POST /api/videos/{id}/update
     */
    public function update(Request $request, $id)
    {
        $video = Video::findOrFail($id);

        $request->validate([
            'category_id' => 'sometimes|exists:categories,id',
            'presenter_id' => 'sometimes|exists:presenters,id',
            'title' => 'sometimes|string|max:255',
            'episode_number' => 'sometimes|integer',
            'description' => 'nullable|string',
            'video' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:512000',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'guests' => 'nullable|array',
            'guests.*' => 'exists:presenters,id',
            'order' => 'nullable|integer',
        ]);

        // تحديث الفيديو إذا تم رفع فيديو جديد
        if ($request->hasFile('video')) {
            // حذف الفيديو القديم
            if ($video->video_url) {
                Storage::disk('public')->delete($video->video_url);
            }

            $videoPath = $request->file('video')->store('videos', 'public');
            $fullVideoPath = storage_path('app/public/' . $videoPath);

            // حساب المدة الجديدة
            $duration = VideoHelper::getVideoDuration($fullVideoPath);

            $video->video_url = $videoPath;
            $video->duration = $duration;
        }

        // تحديث الصورة المصغرة إذا تم رفعها
        if ($request->hasFile('thumbnail')) {
            // حذف الصورة القديمة
            if ($video->thumbnail) {
                Storage::disk('public')->delete($video->thumbnail);
            }

            $video->thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        // تحديث باقي البيانات
        $video->update($request->only([
            'category_id',
            'presenter_id',
            'title',
            'episode_number',
            'description',
            'order',
        ]));

        // تحديث الضيوف
        if ($request->has('guests')) {
            $video->guests()->sync($request->guests);
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الفيديو بنجاح',
            'data' => new VideoDetailResource($video->load(['category', 'presenter', 'guests'])),
        ]);
    }

    /**
     * حذف فيديو (Admin)
     * DELETE /api/videos/{id}
     */
    public function destroy($id)
    {
        $video = Video::findOrFail($id);

        // حذف الفيديو من الـ Storage
        if ($video->video_url) {
            Storage::disk('public')->delete($video->video_url);
        }

        // حذف الصورة المصغرة
        if ($video->thumbnail) {
            Storage::disk('public')->delete($video->thumbnail);
        }

        // حذف الفيديو من الداتابيز
        $video->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الفيديو بنجاح',
        ]);
    }
}
