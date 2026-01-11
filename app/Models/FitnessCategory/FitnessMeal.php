<?php

namespace App\Models\FitnessCategory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FitnessMeal extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'prep_time',
        'calories',
        'serving_size',
        'protein',
        'carbs',
        'sugar',
        'magnesium',
        'category_id',
        'tags',
    ];

    protected $casts = [
        'prep_time' => 'integer',
        'calories' => 'decimal:2',
        'serving_size' => 'decimal:2',
        'protein' => 'decimal:2',
        'carbs' => 'decimal:2',
        'sugar' => 'decimal:2',
        'magnesium' => 'decimal:2',
        'tags' => 'array',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(FitnessMealCategory::class, 'category_id');
    }
}