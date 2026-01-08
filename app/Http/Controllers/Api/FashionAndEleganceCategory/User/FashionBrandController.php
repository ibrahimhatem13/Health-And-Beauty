<?php

namespace App\Http\Controllers\Api\FashionAndEleganceCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\FashionAndEleganceCategory\FashionBrandResource;
use App\Http\Resources\FashionAndEleganceCategory\FashionProductResource;
use App\Models\FashionAndEleganceCategory\FashionBrand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FashionBrandController extends Controller
{
    // Get all active brands
    public function index(Request $request): JsonResponse
    {
        $query = FashionBrand::active()->withCount('activeProducts');

        // Search by name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $brands = $query->paginate(20);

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

    // Get single brand
    public function show(int $id): JsonResponse
    {
        $brand = FashionBrand::where('id', $id)
            ->active()
            ->withCount('activeProducts')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => new FashionBrandResource($brand)
        ]);
    }

    // Get brand products
    public function products(int $id): JsonResponse
    {
        $brand = FashionBrand::where('id', $id)->active()->firstOrFail();

        $products = $brand->activeProducts()
            ->with(['subcategory', 'primaryImage'])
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