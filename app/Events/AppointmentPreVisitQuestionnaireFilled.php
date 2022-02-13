<?php

namespace App\Events;

use App\Models\Appointment;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class AppointmentPreVisitQuestionnaireFilled
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * @var Appointment
     */
    public $appointment;

    /**
     * Create a new event instance.
     *
     * @param Appointment $appointment
     *
     * @return void
     */
    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;

        Log::info(
            "Appointment pre-visit questionnaire filled, " .
            "appointment_id: " . $appointment->id
        );
    }
}
