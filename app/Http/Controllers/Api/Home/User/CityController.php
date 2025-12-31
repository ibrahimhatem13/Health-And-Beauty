<?php

namespace App\Http\Controllers\Api\Home\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\Home\CityResource;
use App\Models\Home\City;

class CityController extends Controller
{
    /**
     * عرض جميع المدن
     * GET /api/cities
     */
    public function index()
    {
        $cities = City::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => CityResource::collection($cities),
        ]);
    }
}