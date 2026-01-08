<?php

namespace App\Http\Controllers\Api\BeautyAndCareCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\BeautyAndCareCategory\BeautyProductResource;
use App\Models\BeautyAndCareCategory\BeautyProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BeautyProductController extends Controller
{
    // Get all products with filters
    public function index(Request $request): JsonResponse
    {
        $query = BeautyProduct::active()
            ->with(['brand', 'subcategory', 'primaryImage']);

        // Filter by subcategory
        if ($request->filled('subcategory_id')) {
            $query->where('beauty_subcategory_id', $request->subcategory_id);
        }
        // Filter by brand
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }
        // Filter by new products
        if ($request->boolean('is_new')) {
            $query->new();
        }
        // Price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $products = $query->paginate(20);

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

    // Get single product
    public function show(int $id): JsonResponse
    {
        $product = BeautyProduct::where('id', $id)
            ->active()
            ->with([
                'brand',
                'subcategory',
                'images' => fn($q) => $q->orderBy('order')
            ])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => new BeautyProductResource($product)
        ]);
    }

    // Get new products
    public function newProducts(): JsonResponse
    {
        $products = BeautyProduct::active()
            ->new()
            ->with(['brand', 'primaryImage'])
            ->limit(12)
            ->get();

        return response()->json([
            'success' => true,
            'data' => BeautyProductResource::collection($products)
        ]);
    }

    // top products
    public function topRated()
    {
        $products = BeautyProduct::active()
            ->where('rating', '>', 0)
            ->orderBy('rating', 'desc')
            ->orderBy('reviews_count', 'desc')
            ->paginate(5);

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
