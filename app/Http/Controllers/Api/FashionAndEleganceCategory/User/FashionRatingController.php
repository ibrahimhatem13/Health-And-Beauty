<?php

namespace App\Http\Controllers\Api\FashionAndEleganceCategory\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRatingRequest;
use App\Http\Resources\RatingResource;
use App\Models\Rating;
use App\Models\FashionAndEleganceCategory\FashionProduct;
use App\Models\FashionAndEleganceCategory\FashionBrand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FashionRatingController extends Controller
{
    /**
     * إضافة تقييم لمنتج أو شركة
     */
    public function store(StoreRatingRequest $request): JsonResponse
    {
        $userId = auth()->id();
        $ratableType = $request->ratable_type;
        $ratableId = $request->ratable_id;

        // تحقق من عدم وجود تقييم سابق
        $existingRating = Rating::where('user_id', $userId)
            ->where('ratable_type', $ratableType)
            ->where('ratable_id', $ratableId)
            ->first();

        if ($existingRating) {
            return response()->json([
                'success' => false,
                'message' => 'لقد قمت بتقييم هذا العنصر من قبل'
            ], 422);
        }

        // إنشاء التقييم
        $rating = Rating::create([
            'user_id' => $userId,
            'ratable_type' => $ratableType,
            'ratable_id' => $ratableId,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'appointment_id' => null, // مش محتاجين appointment في الجمال والعناية
        ]);

        // تحديث متوسط التقييم
        $ratable = $ratableType::find($ratableId);
        if ($ratable && method_exists($ratable, 'updateRating')) {
            $ratable->updateRating();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة التقييم بنجاح',
            'data' => new RatingResource($rating->load('user'))
        ], 201);
    }

    /**
     * تحديث تقييم موجود
     */
    public function update(Request $request, $id): JsonResponse
    {
        $rating = Rating::where('user_id', auth()->id())
            ->findOrFail($id);

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $rating->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        // تحديث متوسط التقييم
        $ratable = $rating->ratable;
        if ($ratable && method_exists($ratable, 'updateRating')) {
            $ratable->updateRating();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث التقييم بنجاح',
            'data' => new RatingResource($rating->load('user'))
        ]);
    }

    /**
     * حذف تقييم
     */
    public function destroy($id): JsonResponse
    {
        $rating = Rating::where('user_id', auth()->id())
            ->findOrFail($id);

        $ratable = $rating->ratable;
        $rating->delete();

        // تحديث متوسط التقييم
        if ($ratable && method_exists($ratable, 'updateRating')) {
            $ratable->updateRating();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم حذف التقييم بنجاح'
        ]);
    }

    /**
     * الحصول على تقييمات منتج
     */
    public function productRatings($id): JsonResponse
    {
        $product = FashionProduct::where('id', $id)->firstOrFail();

        $ratings = $product->ratings()
            ->with('user')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => RatingResource::collection($ratings),
            'meta' => [
                'average_rating' => round($product->rating, 1),
                'total_ratings' => $product->reviews_count,
                'ratings_breakdown' => $this->getRatingsBreakdown($product),
            ],
            'pagination' => [
                'current_page' => $ratings->currentPage(),
                'last_page' => $ratings->lastPage(),
                'per_page' => $ratings->perPage(),
                'total' => $ratings->total(),
            ]
        ]);
    }

    /**
     * الحصول على تقييمات شركة
     */
    public function brandRatings($id): JsonResponse
    {
        $brand = FashionBrand::where('id', $id)->firstOrFail();

        $ratings = $brand->ratings()
            ->with('user')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => RatingResource::collection($ratings),
            'meta' => [
                'average_rating' => round($brand->rating, 1),
                'total_ratings' => $brand->ratings()->count(),
                'ratings_breakdown' => $this->getRatingsBreakdown($brand),
            ],
            'pagination' => [
                'current_page' => $ratings->currentPage(),
                'last_page' => $ratings->lastPage(),
                'per_page' => $ratings->perPage(),
                'total' => $ratings->total(),
            ]
        ]);
    }

    /**
     * الحصول على تقييم المستخدم لمنتج أو شركة
     */
    public function getUserRating(Request $request): JsonResponse
    {
        $request->validate([
            'ratable_type' => 'required|string',
            'ratable_id' => 'required|integer',
        ]);

        $rating = Rating::where('user_id', auth()->id())
            ->where('ratable_type', $request->ratable_type)
            ->where('ratable_id', $request->ratable_id)
            ->first();

        if (!$rating) {
            return response()->json([
                'success' => true,
                'data' => null,
                'message' => 'لم تقم بتقييم هذا العنصر بعد'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => new RatingResource($rating->load('user'))
        ]);
    }

    /**
     * توزيع التقييمات (عدد كل نجمة)
     */
    private function getRatingsBreakdown($model): array
    {
        $breakdown = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $model->ratings()->where('rating', $i)->count();
            $breakdown[$i . '_stars'] = $count;
        }
        return $breakdown;
    }
}