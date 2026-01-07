<?php

namespace App\Http\Controllers\Api\FashionAndEleganceCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FashionAndEleganceCategory\Banner\StoreFashionBannerRequest;
use App\Http\Requests\FashionAndEleganceCategory\Banner\UpdateFashionBannerRequest;
use App\Http\Resources\FashionAndEleganceCategory\FashionBannerResource;
use App\Models\FashionAndEleganceCategory\FashionBanner;
use Illuminate\Support\Facades\Storage;

class AdminFashionBannerController extends Controller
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

    public function store(StoreFashionBannerRequest $request)
    {
        $storeValidated = $request->validated();

        if ($request->hasFile('image')) {
            $storeValidated['image'] = $request->file('image')->store('Fashion/FashionBanners', 'public');
        }
        $banner = FashionBanner::create($storeValidated);

        return $this->successResponse([
            'Banner created successfully',
            'data' => new FashionBannerResource($banner),
        ], 201);
    }

    public function show($id)
    {
        $banner = FashionBanner::findOrFail($id);

        if (!$banner) {
            return $this->errorResponse('banner not found', 404);
        }

        return $this->successResponse([
            'banners fetched successfully',
            'data' => new FashionBannerResource($banner),
        ]);
    }

    public function update(UpdateFashionBannerRequest $request, $id)
    {
        $banner = FashionBanner::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }
            $banner->image = $request->file('image')->store('Fashion/FashionBanners', 'public');
        }

        $banner->update($request->only(['title', 'description', 'link', 'order', 'is_active']));

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث البانر بنجاح',
            'data' => new FashionBannerResource($banner),
        ]);
    }

    public function destroy($id)
    {
        $banners = FashionBanner::findOrFail($id);

        if (!$banners) {
            return $this->errorResponse('banner not found', 404);
        }
        if ($banners->image) {
            Storage::disk('public')->delete($banners->image);
        }

        $banners->delete();

        return $this->successResponse('banner deleted successfully');
    }

    // حاجة مقترحة بعدين 
    // public function toggleStatus($id)
    // {
    //     $ad = Ad::find($id);

    //     if (!$ad) {
    //         // return response()->json([
    //         //     'success' => false,
    //         //     'message' => 'Ad not found'
    //         // ], 404);
    //         return $this->errorResponse('Ad not found', 404);
    //     }

    //     $ad->update(['is_active' => !$ad->is_active]);

    //     // return response()->json([
    //     //     'success' => true,
    //     //     'message' => 'Ad status updated successfully',
    //     //     'data' => $ad
    //     // ]);
    //     return $this->successResponse('Ad status updated successfully', $ad);
    // }

}
