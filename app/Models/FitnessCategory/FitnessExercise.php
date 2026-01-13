<?php

namespace App\Models\FitnessCategory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FitnessExercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'video',
        'video_duration',
        'duration',
        'sets',
        'reps',
        'level',
        'category_id',
        'calories_burned',
        'image',
    ];

    protected $casts = [
        'duration' => 'integer',
        'video_duration' => 'integer', // إضافة
        'sets' => 'integer',
        'reps' => 'integer',
        'calories_burned' => 'integer',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(FitnessExerciseCategory::class, 'category_id');
    }

    public function planWeekExercises()
    {
        return $this->hasMany(FitnessPlanWeekExercise::class, 'exercise_id');
    }

    public function userLogs()
    {
        return $this->hasMany(FitnessUserExerciseLog::class, 'exercise_id');
    }

    public function videoViews()
    {
        return $this->hasMany(FitnessUserExerciseVideoView::class, 'exercise_id');
    }
}
