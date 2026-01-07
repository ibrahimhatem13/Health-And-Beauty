<?php

namespace App\Http\Controllers\Api\GeneralHealthCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\GeneralHeathCategory\SpecialtyResource;
use App\Models\GeneralHealthCategory\Specialty;
use Illuminate\Http\Request;

class SpecialtyController extends Controller
{
    /**
     * عرض كل التخصصات
     * GET /api/specialties
     */
    public function index()
    {
        $specialties = Specialty::active()->orderBy('order')->get();

        // filter by type
        if (request()->filled('type')) {
            $specialties = $specialties->where('type', request()->type);
        }

        // search
        if (request()->filled('search')) {
            $specialties = $specialties->where('name', 'like', '%' . request()->search . '%');
        }

        return SpecialtyResource::collection($specialties);
    }

    /**
     * عرض تخصص معين
     * GET /api/specialties/{id}
     */
    public function show($id)
    {
        $specialty = Specialty::active()->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new SpecialtyResource($specialty),
        ]);
    }
}