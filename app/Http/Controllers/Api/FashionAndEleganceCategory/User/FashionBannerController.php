<?php

namespace App\Http\Controllers\Api\FashionAndEleganceCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\FashionAndEleganceCategory\FashionBannerResource;
use App\Models\FashionAndEleganceCategory\FashionBanner;

class FashionBannerController extends Controller
{
    private function successResponse($message, $data = null, $status = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }
    private function errorResponse($message,  $status = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $status);
    }

    public function index()
    {
        $banners = FashionBanner::orderBy('order')->get();

        return FashionBannerResource::collection($banners);
    }

    public function show($id)
    {
        $banner = FashionBanner::findOrFail($id);

        if (!$banner) {
            return $this->errorResponse('banners not found', 404);
        }

        return $this->successResponse([
            'banners fetched successfully',
            'data' => new FashionBannerResource($banner),
        ]);
    }

}
