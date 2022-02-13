<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCancelFieldsInAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('appointments', 'cancel')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->boolean('cancel')->nullable()->default(false)->after('destination_address');
            });
        }
        if (!Schema::hasColumn('appointments', 'cancellation_reason')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->integer('cancellation_reason')->nullable()->after('cancel');
            });
        }
        if (!Schema::hasColumn('appointments', 'cancellation_reason_text')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->string('cancellation_reason_text')->nullable()->after('cancellation_reason');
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
        if (Schema::hasColumn('appointments', 'cancel')) {
            Schema::table('appointments', function($table) {
                $table->dropColumn('cancel');
            });
        }
        if (Schema::hasColumn('appointments', 'cancellation_reason')) {
            Schema::table('appointments', function($table) {
                $table->dropColumn('cancellation_reason');
            });
        }
        if (Schema::hasColumn('appointments', 'cancellation_reason_text')) {
            Schema::table('appointments', function($table) {
                $table->dropColumn('cancellation_reason_text');
            });
        }
    }
}
