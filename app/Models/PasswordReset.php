<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PasswordReset extends Model
{
    protected $table = 'password_resets';
    protected $fillable = [
        'email',
        'otp',
        'expires_at',
    ];
    public $timestamps = false; // مهم جداً

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    // // Generate OTP
    // public static function generateOTP($identifier)
    // {
    //     // حذف الـ OTPs القديمة
    //     static::where('identifier', $identifier)->delete();

    //     $otp = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);

    //     return static::create([
    //         'identifier' => $identifier,
    //         'otp' => $otp,
    //         'expires_at' => Carbon::now()->addMinutes(10),
    //         'attempts' => 0,
    //     ]);
    // }

    // // Verify OTP
    // public static function verify($identifier, $otp)
    // {
    //     $record = static::where('identifier', $identifier)
    //         ->where('otp', $otp)
    //         ->where('expires_at', '>', Carbon::now())
    //         ->where('attempts', '<', 5)
    //         ->first();

    //     if (!$record) {
    //         // زيادة عدد المحاولات
    //         static::where('identifier', $identifier)
    //             ->increment('attempts');
    //         return false;
    //     }

    //     return $record;
    // }
}