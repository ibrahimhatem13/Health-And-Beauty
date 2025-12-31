<?php

namespace App\Http\Controllers\Api\GeneralHealthCategory\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GeneralHealthCategory\Specialty\StoreSpecialtyRequest;
use App\Http\Requests\GeneralHealthCategory\Specialty\UpdateSpecialtyRequest;
use App\Http\Resources\GeneralHeathCategory\SpecialtyResource;
use App\Models\GeneralHealthCategory\Specialty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSpecialtyController extends Controller
{
    /**
     * عرض جميع التخصصات
     * GET /api/admin/specialties
     */
    public function index(Request $request)
    {
        $query = Specialty::query();

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $specialties = $query->withCount('hospitals')
            ->orderBy('name')
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'success' => true,
            'data' => SpecialtyResource::collection($specialties),
            'meta' => [
                'current_page' => $specialties->currentPage(),
                'last_page' => $specialties->lastPage(),
                'per_page' => $specialties->perPage(),
                'total' => $specialties->total(),
            ],
        ]);
    }

    /**
     * إنشاء تخصص جديد
     * POST /api/admin/specialties
     */
    public function store(StoreSpecialtyRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('specialties', 'public');
        }

        $specialty = Specialty::create($data);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء التخصص بنجاح',
            'data' => new SpecialtyResource($specialty),
        ], 201);
    }

    /**
     * عرض تفاصيل تخصص
     * GET /api/admin/specialties/{id}
     */
    public function show($id)
    {
        $specialty = Specialty::withCount(['hospitals', 'doctors'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new SpecialtyResource($specialty),
        ]);
    }

    /**
     * تحديث تخصص
     * PUT /api/admin/specialties/{id}
     */
    public function update(UpdateSpecialtyRequest $request, $id)
    {
        $specialty = Specialty::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Delete old image
            if ($specialty->image) {
                Storage::disk('public')->delete($specialty->image);
            }
            $data['image'] = $request->file('image')->store('specialties', 'public');
        }

        $specialty->update($data);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث التخصص بنجاح',
            'data' => new SpecialtyResource($specialty),
        ]);
    }

    /**
     * حذف تخصص
     * DELETE /api/admin/specialties/{id}
     */
    public function destroy($id)
    {
        $specialty = Specialty::findOrFail($id);

        // Check if specialty has hospitals
        if ($specialty->hospitals()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف التخصص لأنه مرتبط بمستشفيات',
            ], 400);
        }

        if ($specialty->image) {
            Storage::disk('public')->delete($specialty->image);
        }

        $specialty->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف التخصص بنجاح',
        ]);
    }
}