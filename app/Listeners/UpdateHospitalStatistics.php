<?php

namespace App\Listeners;

use App\Events\AppointmentCompleted;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateHospitalStatistics implements ShouldQueue
{
    /**
     * Handle the event.
     */
    public function handle(AppointmentCompleted $event): void
    {
        $appointment = $event->appointment;
        
    }
}