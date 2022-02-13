<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('pet_id');
            $table->bigInteger('user_id');
            $table->bigInteger('type_id');
            $table->bigInteger('status_id');
            $table->bigInteger('resource_id');
            $table->bigInteger('start_at');
            $table->integer('duration');
            $table->string('description')->nullable();
            $table->integer('ezyvet_appointment_id')->nullable();
            $table->integer('ezyvet_contact_id')->nullable();
            $table->string('ezyvet_contact_code', 50)->nullable();
            $table->integer('ezyvet_animal_id')->nullable();
            $table->integer('ezyvet_animal_code')->nullable();
            $table->integer('ezyvet_consult_id')->nullable();
            $table->integer('ezyvet_event_group')->nullable();
            $table->string('destination_address')->nullable();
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
        Schema::dropIfExists('appointments');
    }
}
