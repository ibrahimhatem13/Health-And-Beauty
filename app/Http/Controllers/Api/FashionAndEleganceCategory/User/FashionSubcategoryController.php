<?php

namespace App\Http\Controllers\Api\FashionAndEleganceCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\FashionAndEleganceCategory\FashionSubcategoryResource;
use App\Http\Resources\FashionAndEleganceCategory\FashionProductResource;
use App\Models\FashionAndEleganceCategory\FashionSubcategory;
use App\Models\Home\Category;
use Illuminate\Http\JsonResponse;

class FashionSubcategoryController extends Controller
{
    // Get all subcategories (category_id = 3)
    public function subcategories(): JsonResponse
    {
        $subcategories = FashionSubcategory::where('category_id', 2) 
            ->active()
            ->withCount('activeProducts')
            ->orderBy('order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => FashionSubcategoryResource::collection($subcategories)
        ]);
    }

    // Get subcategory details
    public function subcategoryDetails(int $id): JsonResponse
    {
        $subcategory = FashionSubcategory::where('id', $id)
            ->where('category_id', 2)
            ->active()
            ->withCount('activeProducts')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => new FashionSubcategoryResource($subcategory)
        ]);
    }

    // Get products by subcategory
    public function subcategoryProducts(int $id): JsonResponse
    {
        $subcategory = FashionSubcategory::where('id', $id)
            ->where('category_id', 2)
            ->active()
            ->firstOrFail();

        $products = $subcategory->activeProducts()
            ->with(['brand', 'primaryImage'])
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => FashionProductResource::collection($products),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        ]);
    }
}