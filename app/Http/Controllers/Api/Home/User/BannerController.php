<?php

namespace App\Http\Controllers\Api\Home\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Home\Banner\StoreBannerRequest;
use App\Http\Requests\Home\Banner\UpdateBannerRequest;
use App\Http\Resources\Home\BannerResource;
use Illuminate\Support\Facades\Storage;
use App\Models\Home\Banner;
use Illuminate\Http\Request;


class BannerController extends Controller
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
        $banners = Banner::orderBy('order')->get();

        return BannerResource::collection($banners);
    }

    public function show($id)
    {
        $banner = Banner::findOrFail($id);

        if (!$banner) {
            return $this->errorResponse('banners not found', 404);
        }

        return $this->successResponse([
            'banners fetched successfully',
            'data' => new BannerResource($banner),
        ]);
    }

}
