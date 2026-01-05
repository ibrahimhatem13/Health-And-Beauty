<?php

namespace App\Models\GeneralHealthCategory;

use App\Models\Rating;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospital_id',
        'specialty_id',
        'name',
        'title',
        'image',
        'rating',
        'bio',
        'consultation_fee',
        'is_active',
    ];

    protected $casts = [
        'rating' => 'float',
        'consultation_fee' => 'float',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function specialty()
    {
        return $this->belongsTo(Specialty::class);
    }

    public function schedules()
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function ratings()
    {
        return $this->morphMany(Rating::class, 'ratable');
    }
    // جيب المواعيد المتاحة لدكتور في تاريخ معين
    public function getAvailableSlots($date)
    {
        return $this->schedules()
            ->where('date', $date)
            ->where('is_available', true)
            ->orderBy('time')
            ->get();
    }
}
