<?php

namespace App\Models\GeneralHealthCategory;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalFavorite extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'hospital_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}