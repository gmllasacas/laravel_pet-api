<?php

namespace Database\Seeders;

use App\Models\NotificationSettings;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

/**
 * Class NotificationSettingsSeeder
 *
 * php artisan db:seed --class=NotificationSettingsSeeder
 *
 * @package Database\Seeders
 */
class NotificationSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        try {
            $users = User::get();

            foreach ($users as $user) {
                if (!$user->notification_settings) {
                    NotificationSettings::create([
                        'user_id'                           => $user->id,
                        'appointments_email'                => true,
                        'appointments_sms'                  => false,
                        'appointments_push_notification'    => true,
                        'subscription_email'                => true,
                        'subscription_sms'                  => false,
                        'subscription_push_notification'    => true,
                    ]);
                }
            }

        } catch (\Throwable $e) {
            Log::info(get_class() . $e->getMessage());
        }
    }
}
