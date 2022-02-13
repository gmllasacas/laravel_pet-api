<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePetMembershipPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pet_membership_plans', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('pet_id')->unsigned();
            $table->bigInteger('membership_plan_id')->unsigned();
            $table->boolean('active')->default(false);
            $table->date('init_date')->nullable();
            $table->date('exp_date')->nullable();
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
        Schema::dropIfExists('pet_membership_plans');
    }
}
