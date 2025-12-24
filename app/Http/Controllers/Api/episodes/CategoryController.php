<?php

namespace App\Http\Controllers\Api\episodes;

use App\Http\Controllers\Controller;
use App\Http\Resources\episodes\CategoryResource;
use App\Http\Resources\episodes\CategoryWithVideosResource;
use App\Http\Resources\episodes\VideoResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * عرض كل الـ Categories مع أول 10 فيديوهات من كل Category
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

    // ==================== ADMIN CRUD ====================

    /**
     * عرض كل الـ Categories (Admin)
     * GET /api/categories
     */
    public function index()
    {
        $categories = Category::withCount('videos')->orderBy('order')->get();

        return CategoryResource::collection($categories);
    }

    /**
     * إنشاء Category جديد (Admin)
     * POST /api/categories
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'order' => 'nullable|integer',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'image' => $imagePath,
            'order' => $request->order ?? 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة القسم بنجاح',
            'data' => new CategoryResource($category),
        ], 201);
    }

    /**
     * عرض Category معين (Admin)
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
     * تحديث Category (Admin)
     * POST /api/categories/{id}/update
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255|unique:categories,name,' . $id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {
            // حذف الصورة القديمة
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }

            $category->image = $request->file('image')->store('categories', 'public');
        }

        $category->update([
            'name' => $request->name ?? $category->name,
            'slug' => $request->name ? Str::slug($request->name) : $category->slug,
            'order' => $request->order ?? $category->order,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث القسم بنجاح',
            'data' => new CategoryResource($category),
        ]);
    }

    /**
     * حذف Category (Admin)
     * DELETE /api/categories/{id}
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // التحقق من وجود فيديوهات في القسم
        if ($category->videos()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف القسم لوجود فيديوهات بداخله',
            ], 400);
        }

        // حذف الصورة
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف القسم بنجاح',
        ]);
    }
}
