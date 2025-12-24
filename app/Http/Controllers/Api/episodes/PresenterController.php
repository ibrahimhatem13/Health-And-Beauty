<?php

namespace App\Http\Controllers\Api\episodes;

use App\Http\Controllers\Controller;
use App\Http\Resources\episodes\PresenterResource;
use App\Models\Presenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PresenterController extends Controller
{
    /**
     * عرض كل المقدمين (Admin)
     * GET /api/presenters
     */
    public function index()
    {
        $presenters = Presenter::withCount('videos')->get();

        return PresenterResource::collection($presenters);
    }

    /**
     * إنشاء مقدم جديد (Admin)
     * POST /api/presenters
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('presenters', 'public');
        }

        $presenter = Presenter::create([
            'name' => $request->name,
            'title' => $request->title,
            'bio' => $request->bio,
            'image' => $imagePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المقدم بنجاح',
            'data' => new PresenterResource($presenter),
        ], 201);
    }

    /**
     * عرض مقدم معين (Admin)
     * GET /api/presenters/{id}
     */
    public function show($id)
    {
        $presenter = Presenter::withCount('videos')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PresenterResource($presenter),
        ]);
    }

    /**
     * تحديث مقدم (Admin)
     * POST /api/presenters/{id}/update
     */
    public function update(Request $request, $id)
    {
        $presenter = Presenter::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'title' => 'sometimes|string|max:255',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('image')) {
            if ($presenter->image) {
                Storage::disk('public')->delete($presenter->image);
            }

            $presenter->image = $request->file('image')->store('presenters', 'public');
        }

        $presenter->update($request->only(['name', 'title', 'bio']));

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث المقدم بنجاح',
            'data' => new PresenterResource($presenter),
        ]);
    }

    /**
     * حذف مقدم (Admin)
     * DELETE /api/presenters/{id}
     */
    public function destroy($id)
    {
        $presenter = Presenter::findOrFail($id);

        if ($presenter->videos()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف المقدم لوجود فيديوهات مرتبطة به',
            ], 400);
        }

        if ($presenter->image) {
            Storage::disk('public')->delete($presenter->image);
        }

        $presenter->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المقدم بنجاح',
        ]);
    }
}