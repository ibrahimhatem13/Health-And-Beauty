<?php

namespace App\Http\Controllers\Api\BeautyAndCareCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\BeautyAndCareCategory\BeautyBannerResource;
use App\Models\BeautyAndCareCategory\BeautyBanner;


class BeautyBannerController extends Controller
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
        $banners = BeautyBanner::orderBy('order')->get();

        return BeautyBannerResource::collection($banners);
    }

    public function show($id)
    {
        $banner = BeautyBanner::findOrFail($id);

        if (!$banner) {
            return $this->errorResponse('banners not found', 404);
        }

        return $this->successResponse([
            'banners fetched successfully',
            'data' => new BeautyBannerResource($banner),
        ]);
    }

}
