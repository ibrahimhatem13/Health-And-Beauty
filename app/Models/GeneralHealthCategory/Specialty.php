<?php

namespace App\Models\GeneralHealthCategory;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image',
        'type',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function hospitals()
    {
        return $this->hasMany(Hospital::class);
    }

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }
}
