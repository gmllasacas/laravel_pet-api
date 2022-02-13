<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ExperiencedAggressionToStringInPetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('pets', 'experienced_aggression')) {
            Schema::table('pets', function(Blueprint $table) {
                $table->string('experienced_aggression')->nullable()->change();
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
                $table->boolean('experienced_aggression')->default(false)->change();
            });
        }
    }
}
