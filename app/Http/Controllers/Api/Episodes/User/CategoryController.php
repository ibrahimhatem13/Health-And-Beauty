<?php

namespace App\Http\Controllers\Api\Episodes\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Episodes\StoreCategoryRequest;
use App\Http\Requests\Episodes\UpdateCategoryRequest;
use App\Http\Resources\Episodes\CategoryResource;
use App\Http\Resources\Episodes\CategoryWithVideosResource;
use App\Http\Resources\Episodes\VideoResource;
use App\Models\Home\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    /**
     * عرض كل الـ Categories
     * GET /api/categories
     */
    public function index()
    {
        $categories = Category::withCount('videos')->orderBy('order')->get();

        return CategoryResource::collection($categories);
    }

    /**
     * عرض Category معين
     * GET /api/categories/{id}
     */
    public function show($id)
    {
        $category = Category::withCount('videos')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new CategoryResource($category),
        ]);
    }

    /**
     * عرض كل الـCategory 
     * GET /api/categories-with-videos
     */
    public function categoriesWithVideos(Request $request)
    {
        $categories = Category::with([
            'videos' => function ($query) {
                $query->with(['presenter'])
                    ->orderBy('order')
                    ->take(10);
            }
        ])->orderBy('order')->get();

        return CategoryWithVideosResource::collection($categories);
    }

    /**
     * عرض فيديوهات Category معينة
     * GET /api/categories/{id}/videos
     */
    public function videos(Request $request, $id)
    {
        $category = Category::with([
            'videos' => function ($query) {
                $query->with(['presenter'])
                    ->orderBy('order');
            }
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'category' => new CategoryResource($category),
                'videos' => VideoResource::collection($category->videos),
            ],
        ]);
    }

}
