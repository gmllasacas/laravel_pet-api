<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLocationWeekdaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('location_weekdays', function (Blueprint $table) {
            $table->id();
            $table->integer('location_id')->unsigned();
            $table->string('name', 50);
            $table->string('abbreviation', 3);
            $table->string('open_hours', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('location_weekdays');
    }
}
