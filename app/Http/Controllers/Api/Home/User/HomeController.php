<?php

namespace App\Http\Controllers\Api\Home\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\Episodes\CategoryResource;
use App\Http\Resources\Home\BannerResource;
use App\Http\Resources\Home\ShortVideoResource;
use App\Http\Resources\Home\TipResource;
use App\Models\Home\Category;
use App\Models\Home\Banner;
use App\Models\Home\ShortVideo;
use App\Models\Home\Tip;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * الصفحة الرئيسية - كل البيانات
     * GET /api/home
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // البانرات النشطة
        $banners = Banner::active()
            ->orderBy('order')
            ->get();

        // الأقسام السريعة (أول 4)
        $quickCategories = Category::orderBy('order')
            ->take(4)
            ->get();

        // الفيديوهات القصيرة (أول 3)
        $shortVideos = ShortVideo::active()
            ->orderBy('order')
            ->take(3)
            ->get();

        // النصائح السريعة 
        $tips = Tip::active()
            ->published()
            ->with('doctor')
            ->orderBy('published_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'name' => $user->name,
                    'image' => $user->image ?? null,
                    'welcome_message' => 'دليلك المتكامل لحياة صحية وجمال صحي',
                ],
                'banners' => BannerResource::collection($banners),
                'quick_categories' => CategoryResource::collection($quickCategories),
                'short_videos' => [
                    'section_title' => 'فيديوهات قصيرة',
                    'view_all_link' => '/short-videos',
                    'videos' => ShortVideoResource::collection($shortVideos),
                ],
                'quick_tips' => [
                    'section_title' => 'نصائح سريعة',
                    'tips' => TipResource::collection($tips),
                ],
            ],
        ]);
    }

    /**
     * البحث في الصفحة الرئيسية
     * GET /api/home/search
     */
    public function search(Request $request)
    {
        $query = $request->input('q');

        if (!$query) {
            return response()->json([
                'success' => false,
                'message' => 'يرجى إدخال كلمة البحث',
            ], 400);
        }

        // البحث في الأقسام
        $categories = Category::where('name', 'like', "%{$query}%")
            ->take(5)
            ->get();

        // البحث في النصائح
        $tips = Tip::active()
            ->published()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            })
            ->with('doctor')
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'query' => $query,
                'categories' => CategoryResource::collection($categories),
                'tips' => TipResource::collection($tips),
            ],
        ]);
    }
}
