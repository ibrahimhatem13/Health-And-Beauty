<?php

namespace App\Http\Controllers\Api\BeautyAndCareCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\BeautyAndCareCategory\BeautySubcategoryResource;
use App\Http\Resources\BeautyAndCareCategory\BeautyProductResource;
use App\Models\BeautyAndCareCategory\BeautySubcategory;
use App\Models\Home\Category;
use Illuminate\Http\JsonResponse;

class BeautySubcategoryController extends Controller
{
    // Get all subcategories for Beauty & Care (category_id = 2)
    public function subcategories(): JsonResponse
    {
        $subcategories = BeautySubcategory::where('category_id', 2) // Beauty & Care
            ->active()
            ->withCount('activeProducts')
            ->orderBy('order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => BeautySubcategoryResource::collection($subcategories)
        ]);
    }

    // Get subcategory details
    public function subcategoryDetails(int $id): JsonResponse
    {
        $subcategory = BeautySubcategory::where('id', $id)
            ->where('category_id', 2)
            ->active()
            ->withCount('activeProducts')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => new BeautySubcategoryResource($subcategory)
        ]);
    }

    // Get products by subcategory
    public function subcategoryProducts(int $id): JsonResponse
    {
        $subcategory = BeautySubcategory::where('id', $id)
            ->where('category_id', 2)
            ->active()
            ->firstOrFail();

        $products = $subcategory->activeProducts()
            ->with(['brand', 'primaryImage'])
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
}