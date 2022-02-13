<?php

namespace App\Console\Commands;

use App\Classes\Helpers;
use App\Models\Appointment;
use App\Repositories\NotificationRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Twilio\Exceptions\RestException;

/**
 * Class UpcomminAppointments
 * @package App\Console\Commands
 */
class UpcomminAppointments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'appointments:check_upcoming {day?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checking upcoming appointments and sending notifications to user';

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
        $day = $this->argument('day');

        //24h before appointment
        $start_date = date('Y-m-d', strtotime("+1 days")).' 00:00:00';
        $end_date = date('Y-m-d', strtotime("+1 days")).' 23:59:59';

        if ($day == 'today') {
            $start_date = date('Y-m-d').' 00:00:00';
            $end_date = date('Y-m-d').' 23:59:59';
        }

        $items = Appointment::query()
            ->where('start_at', '>=', strtotime($start_date))
            ->where('start_at', '<=', strtotime($end_date))
            ->where('cancel', false)
            ->get();

        foreach ($items as $item) {
            $text = "Answer a few questions to help us prepare for next appointment.";

            if ($item->pet) {
                $text = "Answer a few questions to help us prepare for {$item->pet->name}'s appointment.";
            }

            $link = config('frontend.web.url') . '/check-in/' . $item->id;
            try {
                if ($item->user) {
                    if ($item->user->notification_settings && $item->user->notification_settings->appointments_sms) {
                        Helpers::sendSMS($item->user, $text . ' ' . $link);
                    }
                    if ($item->user->notification_settings && $item->user->notification_settings->appointments_push_notification) {
                        NotificationRepository::addNotification($item->user->id, $text, '24h before an upcoming appointment', 'Questionnaire', $link);
                    }
                }

                Log::info("Next appointment notification sent, for appointment " . $item->id);

            } catch (RestException $e) {
                echo 'Appointment id: '.$item->id.' '.$e->getMessage().PHP_EOL;
            }
        }

        //7 days before appointment
        $start_date = date('Y-m-d', strtotime("+6 days")).' 00:00:00';
        $end_date = date('Y-m-d', strtotime("+6 days")).' 23:59:59';

        $items = Appointment::query()
            ->where('start_at', '>=', strtotime($start_date))
            ->where('start_at', '<=', strtotime($end_date))
            ->where('cancel', false)
            ->get();

        foreach ($items as $item) {
            $text = "Appointment is next week. We forsee treats and behind-the-ear scratches. 🔮";

            if ($item->pet) {
                $text = $item->pet->name."'s appointment is next week. We forsee treats and behind-the-ear scratches. 🔮";
            }

            $link = config('frontend.web.fear_free_url');
            try {
                if ($item->user) {
                    if ($item->user->notification_settings && $item->user->notification_settings->appointments_sms) {
                        Helpers::sendSMS($item->user, $text . ' ' . $link);
                    }
                    if ($item->user->notification_settings && $item->user->notification_settings->appointments_push_notification) {
                        NotificationRepository::addNotification($item->user->id, $text,
                            '7 days before an upcoming appointment', 'Appointment', $link);
                    }
                }

                Log::info("Next week appointment notification sent, for appointment " . $item->id);

            } catch (RestException $e) {
                echo 'Appointment id: '.$item->id.' '.$e->getMessage().PHP_EOL;
            }
        }

        Log::info("php artisan appointments:check_upcoming $day ran successfully. ");

        return Command::SUCCESS;
    }
}
