<?php

namespace App\Models\FitnessCategory;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FitnessUserExerciseVideoView extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'exercise_id',
        'user_plan_id',
        'week_number',
        'day_number',
        'is_completed',
        'watch_duration',
        'completed_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'watch_duration' => 'integer',
        'week_number' => 'integer',
        'day_number' => 'integer',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exercise()
    {
        return $this->belongsTo(FitnessExercise::class, 'exercise_id');
    }

    public function userPlan()
    {
        return $this->belongsTo(FitnessUserPlan::class, 'user_plan_id');
    }
}
