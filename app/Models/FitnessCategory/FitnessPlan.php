<?php

namespace App\Models\FitnessCategory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FitnessPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'duration_weeks',
        'type',
        'level',
        'success_rate',
        'image',
        'goals',
    ];

    protected $casts = [
        'duration_weeks' => 'integer',
        'success_rate' => 'decimal:2',
        'goals' => 'array',
    ];

    // Relationships
    public function weeks()
    {
        return $this->hasMany(FitnessPlanWeek::class, 'plan_id');
    }

    public function userPlans()
    {
        return $this->hasMany(FitnessUserPlan::class, 'plan_id');
    }
}