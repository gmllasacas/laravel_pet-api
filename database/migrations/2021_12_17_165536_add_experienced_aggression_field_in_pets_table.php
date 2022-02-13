<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExperiencedAggressionFieldInPetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('pets', 'experienced_aggression')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->boolean('experienced_aggression')->default(false)->after('adoption_date');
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
        if (Schema::hasColumn('pets', 'experienced_aggression')) {
            Schema::table('pets', function(Blueprint $table) {
                $table->dropColumn('experienced_aggression');
            });
        }
    }
}
