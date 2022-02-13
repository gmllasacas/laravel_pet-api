<?php

namespace App\Listeners;

use App\Classes\Helpers;
use App\Events\InvoiceApproved;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendInvoiceNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     *
     * @param  \App\Events\InvoiceApproved  $event
     * @return void
     */
    public function handle(InvoiceApproved $event)
    {
        $invoice = $event->invoice; // This is the approved invoice
        $user = $invoice->user;

        if ($user->notification_settings && $user->notification_settings->appointments_sms) {
            $text = 'Thanks for visiting us at ' . config('app.name') . '! 🐶 You can pay your invoice here.';
            $link = config('frontend.web.url') . '/invoice/' . $invoice->id;
            Helpers::sendSMS($user, $text.' '.$link);
        }

        // Add SMS and email notification here.

        Log::info(
            "Notification invoice approved, " .
            "invoice_id: " . $invoice->id
        );
    }
}
