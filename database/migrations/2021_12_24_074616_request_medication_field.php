<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RequestMedicationField extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('prescription_items', 'requested')) {
            Schema::table('prescription_items', function (Blueprint $table) {
                $table->boolean('requested')->default(0)->after('date_start');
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
        if (Schema::hasColumn('prescription_items', 'requested')) {
            Schema::table('prescription_items', function(Blueprint $table) {
                $table->dropColumn('requested');
            });
        }
    }
}
