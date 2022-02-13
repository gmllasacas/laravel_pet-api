<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLocationIdToAppointmensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('appointments', 'location_id')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->integer('location_id')->nullable()->after('user_id');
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
        if (Schema::hasColumn('appointments', 'location_id')) {
            Schema::table('appointments', function(Blueprint $table) {
                $table->dropColumn('location_id');
            });
        }
    }
}
