<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMembershipPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->nullable();
            $table->string('description', 300)->nullable();
            $table->double('annual_price')->default(0);
            $table->string('fear_free_experience')->default('included');
            $table->string('free_app_access')->default('included');
            $table->string('free_comfort_visits')->default('unlimited');
            $table->string('free_telehealth')->nullable();
            $table->string('free_in_person_exam')->nullable();
            $table->string('appointment_turnaround')->nullable();
            $table->string('core_vaccines')->nullable();
            $table->string('new_member_kit')->nullable();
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
        Schema::dropIfExists('membership_plans');
    }
}
