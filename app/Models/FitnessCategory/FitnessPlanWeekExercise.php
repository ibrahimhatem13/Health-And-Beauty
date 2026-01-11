<?php

namespace App\Models\FitnessCategory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FitnessPlanWeekExercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'plan_week_id',
        'exercise_id',
        'day_number',
        'order',
    ];

    protected $casts = [
        'day_number' => 'integer',
        'order' => 'integer',
    ];

    // Relationships
    public function planWeek()
    {
        return $this->belongsTo(FitnessPlanWeek::class, 'plan_week_id');
    }

    public function exercise()
    {
        return $this->belongsTo(FitnessExercise::class, 'exercise_id');
    }
}