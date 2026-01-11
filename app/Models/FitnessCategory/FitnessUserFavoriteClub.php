<?php

namespace App\Models\FitnessCategory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class FitnessUserFavoriteClub extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'club_id',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function club()
    {
        return $this->belongsTo(FitnessClub::class, 'club_id');
    }
}