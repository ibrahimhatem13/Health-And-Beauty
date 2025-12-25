<?php

namespace App\Http\Controllers\Api\episodes;

use App\Http\Controllers\Controller;
use App\Http\Resources\episodes\VideoDetailResource;
use App\Http\Resources\episodes\VideoResource;
use App\Models\Video;
use App\Models\UserVideoProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helpers\VideoHelper;
use App\Http\Requests\episodes\StoreVideoRequest;
use App\Http\Requests\episodes\UpdateVideoRequest;
use Illuminate\Support\Facades\DB;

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

        $videos = $query->orderBy('order')->get();

        return VideoResource::collection($videos);
    }

    /**
     * إنشاء فيديو جديد مع المقدم والضيوف (Admin)
     * POST /api/videos
     */
    public function store(StoreVideoRequest  $request)
    {
        DB::beginTransaction();

        try {
            // 1. التعامل مع المقدم
            if ($request->has('presenter_id')) {
                $presenterId = $request->presenter_id;
            } else {
                // إنشاء مقدم جديد
                $presenterImagePath = null;
                if ($request->hasFile('presenter.image')) {
                    $presenterImagePath = $request->file('presenter.image')->store('presenters', 'public');
                }

                $presenter = \App\Models\Presenter::create([
                    'name' => $request->input('presenter.name'),
                    'title' => $request->input('presenter.title'),
                    'bio' => $request->input('presenter.bio'),
                    'image' => $presenterImagePath,
                ]);
                $presenterId = $presenter->id;
            }

            // 2. رفع الفيديو وحساب المدة
            $videoPath = $request->file('video')->store('videos', 'public');
            $fullVideoPath = storage_path('app/public/' . $videoPath);
            $duration = VideoHelper::getVideoDuration($fullVideoPath);

            // 3. رفع الصورة المصغرة
            $thumbnailPath = null;
            if ($request->hasFile('thumbnail')) {
                $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
            }

            // 4. إنشاء الفيديو
            $video = Video::create([
                'category_id' => $request->category_id,
                'presenter_id' => $presenterId,
                'title' => $request->title,
                'episode_number' => $request->episode_number,
                'description' => $request->description,
                'video_url' => $videoPath,
                'thumbnail' => $thumbnailPath,
                'duration' => $duration,
                'order' => $request->order ?? 0,
            ]);

            // 5. التعامل مع الضيوف
            $allGuestIds = [];

            // الضيوف الموجودين
            if ($request->has('existing_guests')) {
                $allGuestIds = array_merge($allGuestIds, $request->existing_guests);
            }

            // الضيوف الجدد
            if ($request->has('new_guests')) {
                foreach ($request->new_guests as $index => $guestData) {
                    $guestImagePath = null;

                    // التعامل مع صورة الضيف
                    if ($request->hasFile("new_guests.{$index}.image")) {
                        $guestImagePath = $request->file("new_guests.{$index}.image")->store('presenters', 'public');
                    }

                    $guest = \App\Models\Presenter::create([
                        'name' => $guestData['name'],
                        'title' => $guestData['title'],
                        'bio' => $guestData['bio'] ?? null,
                        'image' => $guestImagePath,
                    ]);

                    $allGuestIds[] = $guest->id;
                }
            }

            // ربط الضيوف بالفيديو
            if (!empty($allGuestIds)) {
                $video->guests()->attach($allGuestIds);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم إضافة الفيديو بنجاح',
                'data' => new VideoDetailResource($video->load(['category', 'presenter', 'guests'])),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            // حذف الملفات المرفوعة في حالة الخطأ
            if (isset($videoPath)) {
                Storage::disk('public')->delete($videoPath);
            }
            if (isset($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إضافة الفيديو',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * تحديث فيديو (Admin)
     * POST /api/videos/{id}/update
     */
    public function update(UpdateVideoRequest  $request, $id)
    {
        $video = Video::findOrFail($id);

        DB::beginTransaction();

        try {
            // 1. تحديث المقدم
            if ($request->has('presenter_id')) {
                $video->presenter_id = $request->presenter_id;
            } elseif ($request->has('presenter.name')) {
                $presenterImagePath = null;
                if ($request->hasFile('presenter.image')) {
                    $presenterImagePath = $request->file('presenter.image')->store('presenters', 'public');
                }

                $presenter = \App\Models\Presenter::create([
                    'name' => $request->input('presenter.name'),
                    'title' => $request->input('presenter.title'),
                    'bio' => $request->input('presenter.bio'),
                    'image' => $presenterImagePath,
                ]);
                $video->presenter_id = $presenter->id;
            }

            // 2. تحديث الفيديو إذا تم رفع فيديو جديد
            if ($request->hasFile('video')) {
                if ($video->video_url) {
                    Storage::disk('public')->delete($video->video_url);
                }

                $videoPath = $request->file('video')->store('videos', 'public');
                $fullVideoPath = storage_path('app/public/' . $videoPath);
                $duration = VideoHelper::getVideoDuration($fullVideoPath);

                $video->video_url = $videoPath;
                $video->duration = $duration;
            }

            // 3. تحديث الصورة المصغرة
            if ($request->hasFile('thumbnail')) {
                if ($video->thumbnail) {
                    Storage::disk('public')->delete($video->thumbnail);
                }
                $video->thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');
            }

            // 4. تحديث باقي البيانات
            $video->fill($request->only([
                'category_id',
                'title',
                'episode_number',
                'description',
                'order',
            ]));
            // ✅ تأكد إن video_url مش بيتحدث غير لو في file
            if (!$request->hasFile('video')) {
                unset($video->video_url); // أو ما تعملش حاجة
            }
            $video->save();

            // 5. تحديث الضيوف
            if ($request->has('existing_guests') || $request->has('new_guests')) {
                $allGuestIds = [];

                // الضيوف الموجودين
                if ($request->has('existing_guests')) {
                    $allGuestIds = $request->existing_guests;
                }

                // الضيوف الجدد
                if ($request->has('new_guests')) {
                    foreach ($request->new_guests as $index => $guestData) {
                        $guestImagePath = null;
                        if ($request->hasFile("new_guests.{$index}.image")) {
                            $guestImagePath = $request->file("new_guests.{$index}.image")->store('presenters', 'public');
                        }

                        $guest = \App\Models\Presenter::create([
                            'name' => $guestData['name'],
                            'title' => $guestData['title'],
                            'bio' => $guestData['bio'] ?? null,
                            'image' => $guestImagePath,
                        ]);

                        $allGuestIds[] = $guest->id;
                    }
                }

                // استبدال الضيوف
                $video->guests()->sync($allGuestIds);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الفيديو بنجاح',
                'data' => new VideoDetailResource($video->load(['category', 'presenter', 'guests'])),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تحديث الفيديو',
                'error' => $e->getMessage(),
            ], 500);
        }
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
