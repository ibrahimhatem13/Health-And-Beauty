<?php

namespace App\Http\Controllers\Api\GeneralHealthCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\GeneralHeathCategory\HospitalResource;
use App\Models\GeneralHealthCategory\Hospital;
use App\Models\GeneralHealthCategory\HospitalFavorite;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    /**
     * عرض كل المستشفيات بناءً على المدينة والتخصص
     * GET /api/hospitals
     */
    public function index(Request $request)
    {
        $query = Hospital::active()->with(['city', 'specialty']);

        // فلترة تلقائية حسب مدينة اليوزر (إذا كان مسجل دخول)
        if ($request->user() && $request->user()->city_id) {
            $query->where('city_id', $request->user()->city_id);
        }
        // فلترة بالتخصص
        if ($request->has('specialty_id')) {
            $query->where('specialty_id', $request->specialty_id);
        }
        // فلترة بالنوع
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        // فلتر حسب السعر
        if ($request->filled('price_range')) {
            $query->where('price_range', $request->price_range);
        }
        // فلتر حسب التقييم (الحد الأدنى)
        if ($request->filled('rating')) {
            $query->where('rating', '>=', $request->rating);
        }

        // البحث
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        // الترتيب
        $sortBy = $request->input('sort_by', 'rating'); // rating, name, price
        $sortOrder = $request->input('sort_order', 'desc'); // asc, desc
        switch ($sortBy) {
            case 'name':
                $query->orderBy('name', $sortOrder);
                break;
            case 'rating':
                $query->orderBy('rating', $sortOrder);
                break;
            default:
                $query->orderBy('rating', 'desc');
        }
        $hospitals = $query->orderBy('rating', 'desc')->paginate(10);

        return HospitalResource::collection($hospitals);
    }

    /**
     * عرض تفاصيل مستشفى
     * GET /api/hospitals/{id}
     */
    public function show($id)
    {
        $hospital = Hospital::with(['city', 'specialty', 'doctors.specialty'])
            ->withCount('doctors')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new HospitalResource($hospital),
        ]);
    }

    /**
     * عرض المستشفيات فقط
     * GET /api/hospitals/type/hospitals
     */
    public function hospitals(Request $request)
    {
        $request->merge(['type' => 'hospital']);
        return $this->index($request);
    }

    /**
     * عرض العيادات فقط
     * GET /api/hospitals/type/clinics
     */
    public function clinics(Request $request)
    {
        $request->merge(['type' => 'clinic']);
        return $this->index($request);
    }

    /**
     * إضافة/إزالة المستشفى من المفضلة
     * POST /api/hospitals/{id}/favorite
     */
    public function toggleFavorite(Request $request, $id)
    {
        $userId = $request->user()->id;
        $hospital = Hospital::findOrFail($id);

        $favorite = HospitalFavorite::where('user_id', $userId)
            ->where('hospital_id', $id)
            ->first();

        if ($favorite) {
            $favorite->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم إزالة المستشفى من المفضلة',
                'is_favorite' => false,
            ]);
        }

        HospitalFavorite::create([
            'user_id' => $userId,
            'hospital_id' => $id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المستشفى للمفضلة',
            'is_favorite' => true,
        ]);
    }

    
}
