<?php

namespace App\Listeners;

use App\Classes\Helpers;
use App\Events\AppointmentPreVisitQuestionnaireFilled;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class sendAppointmentCheckinNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     *
     * @param  \App\Events\AppointmentPreVisitQuestionnaireFilled  $event
     * @return void
     */
    public function handle(AppointmentPreVisitQuestionnaireFilled $event)
    {
        $appointment = $event->appointment;
        $user = $appointment->user;

        if ($user->notification_settings && $user->notification_settings->appointments_sms) {
            $text = "Hey, it's time to check in. 🧡";
            $signature = hash_hmac(
                'sha256',
                $appointment->id . $appointment->type_id . $appointment->status_id,
                $user->id . $user->email
            );
            $link = config('app.url') . '/web/appointment/' . $appointment->id . '/check-in/' . $signature;
            Helpers::sendSMS($user, $text.' '.$link);

            Log::info(
                "Appointment pre-visit questionnaire filled notification sent, " .
                "url: " . $link
            );
        }

    }
}
