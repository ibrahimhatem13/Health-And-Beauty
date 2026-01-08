<?php

namespace App\Http\Controllers\Api\FashionAndEleganceCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\FashionAndEleganceCategory\FashionProductResource;
use App\Models\FashionAndEleganceCategory\FashionProduct;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FashionProductController extends Controller
{
    // Get all products with filters
    public function index(Request $request): JsonResponse
    {
        $query = FashionProduct::active()
            ->with(['brand', 'subcategory', 'primaryImage']);

        // Filter by subcategory
        if ($request->filled('fashion_subcategory_id')) {
            $query->where('fashion_subcategory_id', $request->subcategory_id);
        }
        // Filter by brand
        if ($request->filled('fashion_brand_id')) {
            $query->where('fashion_brand_id', $request->brand_id);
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
            'data' => FashionProductResource::collection($products),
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
        $product = FashionProduct::where('id', $id)
            ->active()
            ->with([
                'brand',
                'subcategory',
                'images' => fn($q) => $q->orderBy('order')
            ])
            ->firstOrFail();


        return response()->json([
            'success' => true,
            'data' => new FashionProductResource($product)
        ]);
    }

    // Get new products
    public function newProducts(): JsonResponse
    {
        $products = FashionProduct::active()
            ->new()
            ->with(['brand', 'primaryImage'])
            ->limit(12)
            ->get();

        return response()->json([
            'success' => true,
            'data' => FashionProductResource::collection($products)
        ]);
    }

    // top products
    public function topRated()
    {
        $products = FashionProduct::active()
            ->where('rating', '>', 0)
            ->orderBy('rating', 'desc')
            ->orderBy('reviews_count', 'desc')
            ->paginate(5);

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
