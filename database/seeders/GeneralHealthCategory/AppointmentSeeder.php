<?php

namespace Database\Seeders\GeneralHealthCategory;

use App\Models\GeneralHealthCategory\Appointment;
use App\Models\GeneralHealthCategory\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AppointmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $doctors = Doctor::all();

        if ($users->isEmpty() || $doctors->isEmpty()) {
            $this->command->warn('No users or doctors found. Skipping appointment seeding.');
            return;
        }

        // Sample time slots (morning & afternoon)
        $timeSlots = [
            '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
            '14:00', '14:30', '15:00', '15:30', '16:00', '16:30',
        ];

        // We'll create ~20-30 realistic appointments
        $appointments = [];

        // Base date: start from mid-January 2026
        $startDate = Carbon::parse('2026-01-10');

        foreach (range(0, 14) as $i) {  // ~25 appointments
            $user = $users->random();
            $doctor = $doctors->random();

            // Vary date: next 6 weeks roughly
            $daysAhead = rand(5, 45);
            $date = $startDate->copy()->addDays($daysAhead);

            // Pick random time slot
            $time = $timeSlots[array_rand($timeSlots)];

            // Random status distribution
            $statusWeights = ['pending' => 35, 'confirmed' => 40, 'completed' => 15, 'cancelled' => 10];
            $status = $this->weightedRandomStatus($statusWeights);

            // Occasionally make two appointments on same day but different times (realistic)
            if (rand(1, 10) <= 2) {
                $time = $this->getNonConflictingTime($timeSlots, $time);
            }

            $appointments[] = [
                'user_id'    => $user->id,
                'doctor_id'  => $doctor->id,
                'date'       => $date->format('Y-m-d'),
                'time'       => $time,
                'status'     => $status,
                'created_at' => now()->subDays(rand(1, 60)),
                'updated_at' => now(),
            ];
        }

        // Insert in bulk
        Appointment::insert($appointments);

        $this->command->info('Created ' . count($appointments) . ' sample appointments.');
    }

    /**
     * Simple weighted random status picker
     */
    private function weightedRandomStatus(array $weights): string
    {
        $rand = mt_rand(1, array_sum($weights));
        $cumulative = 0;

        foreach ($weights as $status => $weight) {
            $cumulative += $weight;
            if ($rand <= $cumulative) {
                return $status;
            }
        }

        return 'pending'; // fallback
    }

    /**
     * Pick a different time if we want multiple on same day
     */
    private function getNonConflictingTime(array $slots, string $current): string
    {
        $filtered = array_filter($slots, fn($t) => $t !== $current);
        return $filtered ? $filtered[array_rand($filtered)] : $current;
    }
}