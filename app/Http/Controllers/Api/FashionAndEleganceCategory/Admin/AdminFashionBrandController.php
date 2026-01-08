<?php

namespace App\Http\Controllers\Api\FashionAndEleganceCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FashionAndEleganceCategory\Brand\StoreFashionBrandRequest;
use App\Http\Requests\FashionAndEleganceCategory\Brand\UpdateFashionBrandRequest;
use App\Http\Resources\FashionAndEleganceCategory\FashionBrandResource;
use App\Models\FashionAndEleganceCategory\FashionBrand;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AdminFashionBrandController extends Controller
{
    public function index(): JsonResponse
    {
        $brands = FashionBrand::withCount('products')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => FashionBrandResource::collection($brands),
            'pagination' => [
                'current_page' => $brands->currentPage(),
                'last_page' => $brands->lastPage(),
                'per_page' => $brands->perPage(),
                'total' => $brands->total(),
            ]
        ]);
    }

    public function store(StoreFashionBrandRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('Fashion/fashion_brands', 'public');
        }

        $brand = FashionBrand::create($data);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء العلامة التجارية بنجاح',
            'data' => new FashionBrandResource($brand)
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $brand = FashionBrand::withCount('products')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new FashionBrandResource($brand)
        ]);
    }

    public function update(UpdateFashionBrandRequest $request, $id): JsonResponse
    {
        $brand = FashionBrand::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }
            $data['logo'] = $request->file('logo')->store('Fashion/fashion_brands', 'public');
        }

        $brand->update($data);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث العلامة التجارية بنجاح',
            'data' => new FashionBrandResource($brand)
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $brand = FashionBrand::findOrFail($id);

        if ($brand->logo) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف العلامة التجارية بنجاح'
        ]);
    }
}