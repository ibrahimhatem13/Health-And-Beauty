<?php

namespace App\Models\FashionAndEleganceCategory;

use App\Models\Home\Category;
use App\Models\Rating;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FashionProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'fashion_brand_id',
        'category_id',
        'fashion_subcategory_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'discount_percentage',
        'rating',
        'reviews_count',
        'is_new',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'rating' => 'float',
        'is_new' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(FashionBrand::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(FashionSubcategory::class, 'fashion_subcategory_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(FashionProductImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(FashionProductImage::class)->where('is_primary', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeNew($query)
    {
        return $query->where('is_new', true);
    }
    public function ratings()
    {
        return $this->morphMany(Rating::class, 'ratable');
    }

    public function getFinalPriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }

    public function getHasDiscountAttribute()
    {
        return !is_null($this->discount_price) && $this->discount_price < $this->price;
    }
    // Get average rating
    public function getAverageRatingAttribute()
    {
        return $this->ratings()->avg('rating') ?? 0;
    }

    // Update product rating and reviews count
    public function updateRating()
    {
        $this->rating = $this->ratings()->avg('rating') ?? 0;
        $this->reviews_count = $this->ratings()->count();
        $this->save();
    }
}
