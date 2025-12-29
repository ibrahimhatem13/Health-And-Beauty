<?php

namespace App\Http\Controllers\Api\Home\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Home\Banner\StoreBannerRequest;
use App\Http\Requests\Home\Banner\UpdateBannerRequest;
use App\Http\Resources\Home\BannerResource;
use Illuminate\Support\Facades\Storage;
use App\Models\Home\Banner;
use Illuminate\Http\Request;


class AdminBannerController extends Controller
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

    public function store(StoreBannerRequest $request)
    {
        $storeValidated = $request->validated();

        if ($request->hasFile('image')) {
            $storeValidated['image'] = $request->file('image')->store('banners', 'public');
        }
        $banner = Banner::create($storeValidated);

        return $this->successResponse([
            'Banner created successfully',
            'data' => new BannerResource($banner),
        ], 201);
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

    public function update(UpdateBannerRequest $request, $id)
    {
        $banner = Banner::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($banner->image) {
                Storage::disk('public')->delete($banner->image);
            }
            $banner->image = $request->file('image')->store('banners', 'public');
        }

        $banner->update($request->only(['title', 'description', 'link', 'order', 'is_active']));

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث البانر بنجاح',
            'data' => new BannerResource($banner),
        ]);
    }

    public function destroy($id)
    {
        $banners = Banner::findOrFail($id);

        if (!$banners) {
            return $this->errorResponse('banners not found', 404);
        }
        if ($banners->image) {
            Storage::disk('public')->delete($banners->image);
        }

        $banners->delete();

        return $this->successResponse('banners deleted successfully');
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
