<?php

namespace App\Http\Controllers\Api\FashionAndEleganceCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FashionAndEleganceCategory\Subcategory\StoreFashionSubcategoryRequest;
use App\Http\Requests\FashionAndEleganceCategory\Subcategory\UpdateFashionSubcategoryRequest;
use App\Http\Resources\FashionAndEleganceCategory\FashionSubcategoryResource;
use App\Models\FashionAndEleganceCategory\FashionSubcategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AdminFashionSubcategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $subcategories = FashionSubcategory::where('category_id', 2)
            ->withCount('products')
            ->orderBy('order')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => FashionSubcategoryResource::collection($subcategories),
            'pagination' => [
                'current_page' => $subcategories->currentPage(),
                'last_page' => $subcategories->lastPage(),
                'per_page' => $subcategories->perPage(),
                'total' => $subcategories->total(),
            ]
        ]);
    }

    public function store(StoreFashionSubcategoryRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('Fashion/fashion_subcategories', 'public');
        }

        $subcategory = FashionSubcategory::create($data);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء التصنيف الفرعي بنجاح',
            'data' => new FashionSubcategoryResource($subcategory)
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $subcategory = FashionSubcategory::where('category_id', 2)
            ->withCount('products')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new FashionSubcategoryResource($subcategory)
        ]);
    }

    public function update(UpdateFashionSubcategoryRequest $request, $id): JsonResponse
    {
        $subcategory = FashionSubcategory::where('category_id', 2)->findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($subcategory->image) {
                Storage::disk('public')->delete($subcategory->image);
            }
            $data['image'] = $request->file('image')->store('Fashion/fashion_subcategories', 'public');
        }

        $subcategory->update($data);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث التصنيف الفرعي بنجاح',
            'data' => new FashionSubcategoryResource($subcategory)
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $subcategory = FashionSubcategory::where('category_id', 2)->findOrFail($id);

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
