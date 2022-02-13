<?php

namespace App\Console\Commands;

use App\Classes\Helpers;
use App\Models\Pet;
use App\Repositories\NotificationRepository;
use Illuminate\Console\Command;
use Twilio\Exceptions\RestException;

class InsuranceNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pet:check_insurance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checking if pet profile with enabled insurance has insurance details, if not sending notifications';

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
        $start_date = date('Y-m-d H:i:00', strtotime("-15 mins"));
        $end_date = date('Y-m-d H:i:59', strtotime("-15 mins"));

        $items = Pet::select('pets.*')
            ->leftJoin('pet_insurances as pi', 'pi.pet_id', '=', 'pets.id')
            ->where('pets.insurance', 1)
            ->where('pets.updated_at', '>=', $start_date)
            ->where('pets.updated_at', '<=', $end_date)
            ->whereNull('pi.id')
            ->get();

        foreach ($items as $item) {
            $text = "Add insurance details for {$item->name} so that we can check for reimbursements for you.";
            $link = config('frontend.web.url') . '/profile/billing/insurance';
            try {
                foreach ($item->parents as $user) {
                    if ($user->notification_settings && $user->notification_settings->subscription_sms) {
                        Helpers::sendSMS($user, $text.' '.$link);
                    }
                    if ($user->notification_settings && $user->notification_settings->subscription_push_notification) {
                        NotificationRepository::addNotification($user->id, $text, 'Insurance Reminder', 'General', $link);
                    }
                }
            } catch (RestException $e) {
                echo 'Appointment id: '.$item->id.' '.$e->getMessage().PHP_EOL;
            }
        }
    }
}
