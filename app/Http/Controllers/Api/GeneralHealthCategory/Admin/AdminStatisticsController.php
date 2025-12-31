<?php

namespace App\Http\Controllers\Api\GeneralHealthCategory\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralHealthCategory\Appointment;
use App\Models\GeneralHealthCategory\Doctor;
use App\Models\GeneralHealthCategory\Hospital;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class AdminStatisticsController extends Controller
{
    /**
     * عرض الإحصائيات العامة
     * GET /api/admin/statistics
     */
    public function index(Request $request)
    {
        // الفترة الزمنية
        $dateFrom = $request->input('date_from', now()->startOfMonth());
        $dateTo = $request->input('date_to', now()->endOfMonth());

        // إحصائيات عامة
        $statistics = [
            'overview' => [
                'total_users' => User::where('role', 'user')->count(),
                'total_hospitals' => Hospital::count(),
                'total_doctors' => Doctor::count(),
                'total_appointments' => Appointment::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
            ],
            
            'appointments' => [
                'pending' => Appointment::where('status', 'pending')
                    ->whereBetween('created_at', [$dateFrom, $dateTo])
                    ->count(),
                'confirmed' => Appointment::where('status', 'confirmed')
                    ->whereBetween('created_at', [$dateFrom, $dateTo])
                    ->count(),
                'completed' => Appointment::where('status', 'completed')
                    ->whereBetween('created_at', [$dateFrom, $dateTo])
                    ->count(),
                'cancelled' => Appointment::where('status', 'cancelled')
                    ->whereBetween('created_at', [$dateFrom, $dateTo])
                    ->count(),
            ],
            
            'payments' => [
                'total_amount' => Payment::where('status', 'completed')
                    ->whereBetween('created_at', [$dateFrom, $dateTo])
                    ->sum('amount'),
                'total_transactions' => Payment::where('status', 'completed')
                    ->whereBetween('created_at', [$dateFrom, $dateTo])
                    ->count(),
                'by_method' => [
                    'card' => Payment::where('status', 'completed')
                        ->where('payment_method', 'card')
                        ->whereBetween('created_at', [$dateFrom, $dateTo])
                        ->sum('amount'),
                    'cash' => Payment::where('status', 'completed')
                        ->where('payment_method', 'cash')
                        ->whereBetween('created_at', [$dateFrom, $dateTo])
                        ->sum('amount'),
                    'apple_pay' => Payment::where('status', 'completed')
                        ->where('payment_method', 'apple_pay')
                        ->whereBetween('created_at', [$dateFrom, $dateTo])
                        ->sum('amount'),
                ],
            ],
            
            'top_hospitals' => Hospital::withCount(['appointments' => function ($query) use ($dateFrom, $dateTo) {
                    $query->whereBetween('created_at', [$dateFrom, $dateTo]);
                }])
                ->orderBy('appointments_count', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($hospital) {
                    return [
                        'id' => $hospital->id,
                        'name' => $hospital->name,
                        'appointments_count' => $hospital->appointments_count,
                    ];
                }),
            
            'top_doctors' => Doctor::withCount(['appointments' => function ($query) use ($dateFrom, $dateTo) {
                    $query->whereBetween('created_at', [$dateFrom, $dateTo]);
                }])
                ->orderBy('appointments_count', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($doctor) {
                    return [
                        'id' => $doctor->id,
                        'name' => $doctor->name,
                        'specialty' => $doctor->specialty->name,
                        'appointments_count' => $doctor->appointments_count,
                    ];
                }),
            
            'recent_appointments' => Appointment::with(['user', 'doctor', 'hospital'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($appointment) {
                    return [
                        'id' => $appointment->id,
                        'patient_name' => $appointment->user->name,
                        'doctor_name' => $appointment->doctor->name,
                        'hospital_name' => $appointment->hospital->name,
                        'date' => $appointment->appointment_date,
                        'time' => $appointment->appointment_time,
                        'status' => $appointment->status,
                    ];
                }),
        ];

        return response()->json([
            'success' => true,
            'data' => $statistics,
            'period' => [
                'from' => $dateFrom,
                'to' => $dateTo,
            ],
        ]);
    }
}