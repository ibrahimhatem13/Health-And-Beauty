<?php

namespace App\Models;

use App\Models\GeneralHealthCategory\Appointment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Rating extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'appointment_id',
        'ratable_type',
        'ratable_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
    /**
     * علاقة بـ User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * علاقة Polymorphic
     * يمكن أن يكون: Hospital, Doctor, BeautyProduct, Brand
     */
    public function ratable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope للحصول على التقييمات حسب النوع
     */
    public function scopeForType($query, string $type)
    {
        return $query->where('ratable_type', $type);
    }

    /**
     * Scope للحصول على التقييمات مع Appointments
     */
    public function scopeWithAppointment($query)
    {
        return $query->whereNotNull('appointment_id');
    }

    /**
     * Scope للحصول على التقييمات المباشرة (بدون appointment)
     */
    public function scopeWithoutAppointment($query)
    {
        return $query->whereNull('appointment_id');
    }
}