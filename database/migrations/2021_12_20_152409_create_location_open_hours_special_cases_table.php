<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLocationOpenHoursSpecialCasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('location_open_hours_special_cases', function (Blueprint $table) {
            $table->id();
            $table->integer('location_id')->unsigned();
            $table->string('name', 200);
            $table->date('date');
            $table->string('open_hours', 50)->nullable();
            $table->boolean('closed')->default(false);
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
        Schema::dropIfExists('location_open_hours_special_cases');
    }
}
