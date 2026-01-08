<?php

namespace App\Models\FashionAndEleganceCategory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FashionProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'fashion_product_id',
        'image_path',
        'is_primary',
        'order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(FashionProduct::class, 'fashion_product_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }
}
