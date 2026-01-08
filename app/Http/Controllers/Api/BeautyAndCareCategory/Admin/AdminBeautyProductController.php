<?php

namespace App\Http\Controllers\Api\BeautyAndCareCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BeautyAndCareCategory\Product\StoreBeautyProductRequest;
use App\Http\Requests\BeautyAndCareCategory\Product\UpdateBeautyProductRequest;
use App\Http\Resources\BeautyAndCareCategory\BeautyProductResource;
use App\Models\BeautyAndCareCategory\BeautyProduct;
use App\Models\BeautyAndCareCategory\ProductImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminBeautyProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = BeautyProduct::with(['brand', 'subcategory', 'primaryImage'])
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => BeautyProductResource::collection($products),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        ]);
    }

    public function store(StoreBeautyProductRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $data = $request->except('images');
            $product = BeautyProduct::create($data);

            // Handle multiple images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('Beauty/products', 'public');

                    ProductImage::create([
                        'beauty_product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'order' => $index,
                    ]);
                }
            }

            DB::commit();

            $product->load(['brand', 'subcategory', 'images']);

            return response()->json([
                'success' => true,
                'message' => 'تم إنشاء المنتج بنجاح',
                'data' => new BeautyProductResource($product)
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إنشاء المنتج: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id): JsonResponse
    {
        $product = BeautyProduct::with(['brand', 'subcategory', 'images'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new BeautyProductResource($product)
        ]);
    }

    public function update(UpdateBeautyProductRequest $request, $id): JsonResponse
    {
        try {
            DB::beginTransaction();

            $product = BeautyProduct::findOrFail($id);
            $data = $request->except('images');
            $product->update($data);

            // Handle new images
            if ($request->hasFile('images')) {
                // Delete old images
                foreach ($product->images as $oldImage) {
                    Storage::disk('public')->delete($oldImage->image_path);
                    $oldImage->delete();
                }

                // Add new images
                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('Beauty/products', 'public');

                    ProductImage::create([
                        'beauty_product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'order' => $index,
                    ]);
                }
            }

            DB::commit();

            $product->load(['brand', 'subcategory', 'images']);

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث المنتج بنجاح',
                'data' => new BeautyProductResource($product)
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تحديث المنتج: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id): JsonResponse
    {
        $product = BeautyProduct::findOrFail($id);

        // Delete all images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المنتج بنجاح'
        ]);
    }
}
