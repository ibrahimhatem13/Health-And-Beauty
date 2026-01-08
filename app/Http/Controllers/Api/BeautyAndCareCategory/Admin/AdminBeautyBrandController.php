<?php

namespace App\Http\Controllers\Api\BeautyAndCareCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BeautyAndCareCategory\Brand\StoreBrandRequest;
use App\Http\Requests\BeautyAndCareCategory\Brand\UpdateBrandRequest;
use App\Http\Resources\BeautyAndCareCategory\BrandResource;
use App\Models\BeautyAndCareCategory\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class AdminBeautyBrandController extends Controller
{
    public function index(): JsonResponse
    {
        $brands = Brand::withCount('products')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => BrandResource::collection($brands),
            'pagination' => [
                'current_page' => $brands->currentPage(),
                'last_page' => $brands->lastPage(),
                'per_page' => $brands->perPage(),
                'total' => $brands->total(),
            ]
        ]);
    }

    public function store(StoreBrandRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('Beauty/brands', 'public');
        }

        $brand = Brand::create($data);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء العلامة التجارية بنجاح',
            'data' => new BrandResource($brand)
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $brand = Brand::withCount('products')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new BrandResource($brand)
        ]);
    }

    public function update(UpdateBrandRequest $request, $id): JsonResponse
    {
        $brand = Brand::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($brand->logo) {
                Storage::disk('public')->delete($brand->logo);
            }
            $data['logo'] = $request->file('logo')->store('Beauty/brands', 'public');
        }

        $brand->update($data);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث العلامة التجارية بنجاح',
            'data' => new BrandResource($brand)
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $brand = Brand::findOrFail($id);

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