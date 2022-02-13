<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPetIdFieldIntoPetInsurancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('pet_insurances', 'pet_id')) {
            Schema::table('pet_insurances', function (Blueprint $table) {
                $table->bigInteger('pet_id')->nullable()->after('id');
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
        if (Schema::hasColumn('pet_insurances', 'pet_id')) {
            Schema::table('pet_insurances', function(Blueprint $table) {
                $table->dropColumn('pet_id');
            });
        }
    }
}
