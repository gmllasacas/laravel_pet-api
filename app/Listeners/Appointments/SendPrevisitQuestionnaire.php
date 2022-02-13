<?php

namespace App\Listeners\Appointments;

use App\Classes\Helpers;
use App\Events\Appointments\AppointmentStored;
use App\Models\Location;
use App\Repositories\NotificationRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendPrevisitQuestionnaire implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     *
     * @param  \App\Events\Appointments\AppointmentStored  $event
     * @return void
     */
    public function handle(AppointmentStored $event)
    {
        $appointment = $event->appointment;
        $user = $appointment->user;

        // Currently just one location
        $location = Location::where('active', true)->first();

        $start_date = strtotime(date('Y-m-d 00:00:00') . ' ' . $location->timezone);
        $end_date = strtotime(date('Y-m-d 23:59:59') . ' ' . $location->timezone);

        if ($appointment->start_at >= $start_date && $appointment->start_at <= $end_date) {
            $text = "Answer a few questions to help us prepare for next appointment.";

            if ($appointment->pet) {
                $text = "Answer a few questions to help us prepare for {$appointment->pet->name}'s appointment.";
            }

            $link = config('frontend.web.url') . '/check-in/' . $appointment->id;

            if ($user) {
                if ($user->notification_settings && $user->notification_settings->appointments_sms) {
                    Helpers::sendSMS($user, $text . ' ' . $link);
                    Log::info("SendPrevisitQuestionnaire Listener: SMS sent, for appointment " . $appointment->id);
                }
                if ($user->notification_settings && $user->notification_settings->appointments_push_notification) {
                    NotificationRepository::addNotification($user->id, $text, '24h before an upcoming appointment', 'Questionnaire', $link);
                    Log::info("SendPrevisitQuestionnaire Listener: Push Notification sent, for appointment " . $appointment->id);
                }
            }

            Log::info("SendPrevisitQuestionnaire Listener: Next appointment notification sent, for appointment " . $appointment->id);
        }

        Log::info(
            "Appointments Listener: Send Previsit Questionnaire, " .
            "appointment: " . $appointment->id
        );
    }
}
