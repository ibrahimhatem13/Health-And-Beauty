<?php

namespace App\Http\Controllers\Api\BeautyAndCareCategory\User;

use App\Http\Controllers\Controller;

use App\Http\Resources\BeautyAndCareCategory\ReviewVideoResource;
use App\Models\BeautyAndCareCategory\ReviewVideo;
use App\Models\BeautyAndCareCategory\ReviewVideoComment;
use App\Models\BeautyAndCareCategory\ReviewVideoReaction;
use Illuminate\Http\Request;

class BeautyReviewVideoController extends Controller
{
    /**
     * عرض كل الفيديوهات القصيرة
     * GET /api/review-videos
     */
    public function index(Request $request)
    {
        $videos = ReviewVideo::orderBy('order')->paginate(3);
        return ReviewVideoResource::collection($videos);
    }

    /**
     * عرض فيديو معين
     * GET /api/review-videos/{id}
     */
    public function show(Request $request, $id)
    {
        $video = ReviewVideo::findOrFail($id);
        $userId = $request->user()->id;

        // زيادة عدد المشاهدات
        $video->increment('views_count');

        return response()->json([
            'success' => true,
            'data' => [
                'video' => new ReviewVideoResource($video),
                'user_reaction' => $video->userReaction($userId),
            ],
        ]);
    }

    /**
     * إضافة/تعديل ريأكت
     * POST /api/review-videos/{id}/react
     */
    public function toggleReaction(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|in:like,love',
        ]);

        $userId = $request->user()->id;
        $video = ReviewVideo::findOrFail($id);

        $reaction = ReviewVideoReaction::where('user_id', $userId)
            ->where('review_video_id', $id)
            ->first();

        if ($reaction) {
            if ($reaction->type === $request->type) {
                // إلغاء الريأكت
                $reaction->delete();
                $video->decrement('reactions_count');

                return response()->json([
                    'success' => true,
                    'message' => 'تم إلغاء التفاعل',
                    'data' => [
                        'user_reaction' => null,
                        'reactions_count' => $video->reactions_count,
                    ],
                ]);
            } else {
                // تغيير نوع الريأكت
                $reaction->update(['type' => $request->type]);

                return response()->json([
                    'success' => true,
                    'message' => 'تم تغيير التفاعل',
                    'data' => [
                        'user_reaction' => $request->type,
                        'reactions_count' => $video->reactions_count,
                    ],
                ]);
            }
        }

        // إضافة ريأكت جديد
        ReviewVideoReaction::create([
            'user_id' => $userId,
            'review_video_id' => $id,
            'type' => $request->type,
        ]);

        $video->increment('reactions_count');

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة التفاعل',
            'data' => [
                'user_reaction' => $request->type,
                'reactions_count' => $video->reactions_count,
            ],
        ]);
    }

    /**
     * إضافة تعليق
     * POST /api/review-videos/{id}/comment
     */
    public function addComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|max:500',
        ]);

        $userId = $request->user()->id;
        $video = ReviewVideo::findOrFail($id);

        $comment = ReviewVideoComment::create([
            'user_id' => $userId,
            'review_video_id' => $id,
            'comment' => $request->comment,
        ]);

        $video->increment('comments_count');

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة التعليق بنجاح',
            'data' => [
                'comment' => [
                    'id' => $comment->id,
                    'comment' => $comment->comment,
                    'user' => [
                        'username' => $request->user()->username,
                        'image' => $request->user()->image ?? null,
                    ],
                    'created_at' => $comment->created_at->diffForHumans(),
                ],
                'comments_count' => $video->comments_count,
            ],
        ], 201);
    }

    /**
     * عرض التعليقات
     * GET /api/review-videos/{id}/comments
     */
    public function getComments($id)
    {
        $video = ReviewVideo::findOrFail($id);

        $comments = ReviewVideoComment::where('review_video_id', $id)
            ->with('user')
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $comments->map(function ($comment) {
                return [
                    'id' => $comment->id,
                    'comment' => $comment->comment,
                    'user' => [
                        'username' => $comment->user->username,
                        'image' => $comment->user->image ?? null,
                    ],
                    'created_at' => $comment->created_at->diffForHumans(),
                ];
            }),
            'pagination' => [
                'current_page' => $comments->currentPage(),
                'last_page' => $comments->lastPage(),
                'total' => $comments->total(),
            ],
        ]);
    }

    /**
     * حذف تعليق
     * DELETE /api/review-videos/comments/{id}
     */
    public function deleteComment(Request $request, $id)
    {
        $userId = $request->user()->id;
        $comment = ReviewVideoComment::findOrFail($id);

        // التحقق من أن اليوزر هو صاحب التعليق
        if ($comment->user_id !== $userId) {
            return response()->json([
                'success' => false,
                'message' => 'غير مصرح لك بحذف هذا التعليق',
            ], 403);
        }

        $video = $comment->reviewVideo;
        $comment->delete();
        if ($video) {
            $video->decrement('comments_count');
        }
        return response()->json([
            'success' => true,
            'message' => 'تم حذف التعليق بنجاح',
        ]);
    }
}
