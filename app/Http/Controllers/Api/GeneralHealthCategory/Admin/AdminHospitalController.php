<?php

namespace App\Http\Controllers\Api\GeneralHealthCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GeneralHealthCategory\Hospital\StoreHospitalRequest;
use App\Http\Requests\GeneralHealthCategory\Hospital\UpdateHospitalRequest;
use App\Http\Resources\GeneralHeathCategory\HospitalResource;
use App\Models\GeneralHealthCategory\Hospital;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminHospitalController extends Controller
{
    /**
     * عرض جميع المستشفيات
     * GET /api/admin/hospitals
     */
    public function index(Request $request)
    {
        $query = Hospital::with(['specialty', 'city']);

        // Filters
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('specialty_id')) {
            $query->where('specialty_id', $request->specialty_id);
        }
        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }
        if ($request->filled('price_range')) {
            $query->where('price_range', $request->price_range);
        }
        if ($request->filled('rating')) {
            $query->where('rating', '>=', $request->rating);
        }
        // search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $hospitals = $query->withCount('doctors')
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'success' => true,
            'data' => HospitalResource::collection($hospitals),
            'meta' => [
                'current_page' => $hospitals->currentPage(),
                'last_page' => $hospitals->lastPage(),
                'per_page' => $hospitals->perPage(),
                'total' => $hospitals->total(),
            ],
        ]);
    }

    /**
     * إنشاء مستشفى جديد
     * POST /api/admin/hospitals
     */
    public function store(StoreHospitalRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hospitals', 'public');
        }

        $hospital = Hospital::create($data);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء المستشفى بنجاح',
            'data' => new HospitalResource($hospital->load(['specialty', 'city'])),
        ], 201);
    }

    /**
     * عرض تفاصيل مستشفى
     * GET /api/admin/hospitals/{id}
     */
    public function show($id)
    {
        $hospital = Hospital::with(['specialty', 'city'])
            ->withCount(['doctors', 'appointments'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new HospitalResource($hospital),
        ]);
    }

    /**
     * تحديث مستشفى
     * PUT /api/admin/hospitals/{id}
     */
    public function update(UpdateHospitalRequest $request, $id)
    {
        $hospital = Hospital::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($hospital->image) {
                Storage::disk('public')->delete($hospital->image);
            }
            $data['image'] = $request->file('image')->store('hospitals', 'public');
        }

        $hospital->update($data);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث المستشفى بنجاح',
            'data' => new HospitalResource($hospital->load(['specialty', 'city'])),
        ]);
    }

    /**
     * حذف مستشفى
     * DELETE /api/admin/hospitals/{id}
     */
    public function destroy($id)
    {
        $hospital = Hospital::findOrFail($id);

        // Check if hospital has appointments
        if ($hospital->appointments()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف المستشفى لأنه يحتوي على حجوزات',
            ], 400);
        }

        if ($hospital->image) {
            Storage::disk('public')->delete($hospital->image);
        }

        $hospital->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المستشفى بنجاح',
        ]);
    }
}
