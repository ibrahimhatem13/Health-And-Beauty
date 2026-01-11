<?php

namespace App\Models\FitnessCategory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FitnessPlanWeek extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_id',
        'week_number',
        'title',
        'description',
    ];

    protected $casts = [
        'week_number' => 'integer',
    ];

    // Relationships
    public function plan()
    {
        return $this->belongsTo(FitnessPlan::class, 'plan_id');
    }

    public function exercises()
    {
        return $this->hasMany(FitnessPlanWeekExercise::class, 'plan_week_id');
    }
}