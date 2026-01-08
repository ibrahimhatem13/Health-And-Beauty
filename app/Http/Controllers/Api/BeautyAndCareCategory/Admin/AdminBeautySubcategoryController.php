<?php

namespace App\Http\Controllers\Api\BeautyAndCareCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BeautyAndCareCategory\Subcategory\StoreBeautySubcategoryRequest;
use App\Http\Requests\BeautyAndCareCategory\Subcategory\UpdateBeautySubcategoryRequest;
use App\Http\Resources\BeautyAndCareCategory\BeautySubcategoryResource;
use App\Models\BeautyAndCareCategory\BeautySubcategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AdminBeautySubcategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $subcategories = BeautySubcategory::where('category_id', 2) // Beauty & Care only
            ->withCount('products')
            ->orderBy('order')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => BeautySubcategoryResource::collection($subcategories),
            'pagination' => [
                'current_page' => $subcategories->currentPage(),
                'last_page' => $subcategories->lastPage(),
                'per_page' => $subcategories->perPage(),
                'total' => $subcategories->total(),
            ]
        ]);
    }

    public function store(StoreBeautySubcategoryRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('beauty/subcategories', 'public');
        }

        $subcategory = BeautySubcategory::create($data);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء التصنيف الفرعي بنجاح',
            'data' => new BeautySubcategoryResource($subcategory)
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $subcategory = BeautySubcategory::where('category_id', 2)
            ->withCount('products')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new BeautySubcategoryResource($subcategory)
        ]);
    }

    public function update(UpdateBeautySubcategoryRequest $request, $id): JsonResponse
    {
        $subcategory = BeautySubcategory::where('category_id', 2)->findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($subcategory->image) {
                Storage::disk('public')->delete($subcategory->image);
            }
            $data['image'] = $request->file('image')->store('beauty/subcategories', 'public');
        }

        $subcategory->update($data);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث التصنيف الفرعي بنجاح',
            'data' => new BeautySubcategoryResource($subcategory)
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $subcategory = BeautySubcategory::where('category_id', 2)->findOrFail($id);

        if ($subcategory->image) {
            Storage::disk('public')->delete($subcategory->image);
        }

        $subcategory->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف التصنيف الفرعي بنجاح'
        ]);
    }
}
