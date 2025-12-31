<?php

namespace App\Models\GeneralHealthCategory;

use App\Models\Home\City;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;

    protected $fillable = [
        'specialty_id',
        'city_id',
        'name',
        'description',
        'image',
        'address',
        'phone',
        'rating',
        'price_range',
        'patients_count',
        'specialists_count',
        'experience_years',
        'latitude',
        'longitude',
        'is_active',
        'order',
    ];

    protected $casts = [
        'rating' => 'float',
        'price_range' => 'integer',
        'latitude' => 'float',
        'longitude' => 'float',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function favorites()
    {
        return $this->hasMany(HospitalFavorite::class);
    }

    public function isFavoritedBy($userId)
    {
        return $this->favorites()->where('user_id', $userId)->exists();
    }
}
