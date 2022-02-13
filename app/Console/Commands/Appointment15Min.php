<?php

namespace App\Console\Commands;

use App\Classes\Helpers;
use App\Models\Appointment;
use App\Repositories\NotificationRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Twilio\Exceptions\RestException;

class Appointment15Min extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'appointments:15_min_to_start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Appointment 15mins to start notifications';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $start_date = date('Y-m-d H:i:00', strtotime("+15 mins"));
        $end_date = date('Y-m-d H:i:59', strtotime("+15 mins"));

        $items = Appointment::query()
            ->where('start_at', '>=', strtotime($start_date))
            ->where('start_at', '<=', strtotime($end_date))
            ->where('cancel', false)
            ->get();

        foreach ($items as $item) {
            $text = "Hey, it's time to check in. 🧡";
            $signature = hash_hmac(
                'sha256',
                $item->id . $item->type_id . $item->status_id,
                $item->user->id . $item->user->email
            );
            $link = config('app.url') . '/web/appointment/' . $item->id . '/check-in/' . $signature;
            try {
                if ($item->user->notification_settings && $item->user->notification_settings->appointments_sms) {
                    Helpers::sendSMS($item->user, $text.' '.$link);

                    Log::info(
                        "Appointment pre-visit questionnaire filled notification sent, " .
                        "url: " . $link
                    );
                }
                if ($item->user->notification_settings && $item->user->notification_settings->appointments_push_notification) {
                    NotificationRepository::addNotification($item->user->id, $text,
                        '15 minutes before an upcoming appointment', 'Appointment', $link);

                    Log::info(
                        "Appointment pre-visit questionnaire filled notification set, " .
                        "url: " . $link
                    );
                }
            } catch (RestException $e) {
                echo 'Appointment id: '.$item->id.' '.$e->getMessage().PHP_EOL;
            }
        }

        return Command::SUCCESS;
    }
}
