<?php

namespace App\Models\GeneralHealthCategory;

use App\Models\Home\City;
use App\Models\Rating;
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

    protected $appends = [
        'patients_count',
        'specialists_count',
        'experience_years',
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
    public function ratings()
    {
        return $this->morphMany(Rating::class, 'ratable');
    }

    /**
     * حساب عدد المرضى (المواعيد المكتملة فقط)
     */
    public function getPatientsCountAttribute(): int
    {
        return $this->appointments()
            ->where('status', 'completed')
            ->distinct('user_id')
            ->count('user_id');
    }

    /**
     * حساب عدد المتخصصين (عدد الدكاترة)
     */
    public function getSpecialistsCountAttribute(): int
    {
        return $this->doctors()->count();
    }

    /**
     * حساب سنين الخبرة (من تاريخ الإنشاء)
     */
    public function getExperienceYearsAttribute(): int
    {
        return $this->created_at->diffInYears(now());
    }
    
}
