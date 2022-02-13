<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimezoneFieldToLocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('locations', 'utc')) {
            Schema::table('locations', function(Blueprint $table) {
                $table->dropColumn('utc');
            });
        }

        if (!Schema::hasColumn('locations', 'timezone')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->string('timezone')->nullable()->after('image');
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
        if (Schema::hasColumn('locations', 'timezone')) {
            Schema::table('locations', function(Blueprint $table) {
                $table->dropColumn('timezone');
            });
        }

        if (!Schema::hasColumn('locations', 'utc')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->integer('utc')->nullable()->after('image');
            });
        }
    }
}
