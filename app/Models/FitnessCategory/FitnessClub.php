<?php

namespace App\Models\FitnessCategory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class FitnessClub extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'rating',
        'description',
        'image',
        'subscribers_count',
        'trainers_count',
        'experience_years',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'subscribers_count' => 'integer',
        'trainers_count' => 'integer',
        'experience_years' => 'integer',
    ];

    // Relationships
    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'fitness_user_favorite_clubs', 'club_id', 'user_id')
            ->withTimestamps();
    }
}