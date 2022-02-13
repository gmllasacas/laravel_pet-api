<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPushFieldsToNotificationSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('notification_settings', 'appointments_push_notification')) {
            Schema::table('notification_settings', function (Blueprint $table) {
                $table->boolean('appointments_push_notification')->nullable()->after('appointments_sms');
            });
        }

        if (!Schema::hasColumn('notification_settings', 'subscription_push_notification')) {
            Schema::table('notification_settings', function (Blueprint $table) {
                $table->boolean('subscription_push_notification')->nullable()->after('subscription_sms');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('notification_settings', 'appointments_push_notification')) {
            Schema::table('notification_settings', function(Blueprint $table) {
                $table->dropColumn('appointments_push_notification');
            });
        }

        if (Schema::hasColumn('notification_settings', 'subscription_push_notification')) {
            Schema::table('notification_settings', function(Blueprint $table) {
                $table->dropColumn('subscription_push_notification');
            });
        }
    }
}
