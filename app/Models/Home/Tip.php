<?php

namespace App\Models\Home;

use App\Models\Episodes\Presenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tip extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'content',
        'image',
        'author_id',
        'is_active',
        'order',
        'published_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * علاقة مع الكاتب/الخبير
     */
    public function author()
    {
        return $this->belongsTo(Presenter::class, 'author_id');
    }

    /**
     * Scope للنصائح النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope للنصائح المنشورة
     */
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
    
}