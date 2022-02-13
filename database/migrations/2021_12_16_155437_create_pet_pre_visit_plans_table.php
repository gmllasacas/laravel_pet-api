<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePetPreVisitPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pet_pre_visit_plans', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('pet_id')->unsigned();
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('ezyvet_attachment_id')->nullable();
            $table->foreign('pet_id')->references('id')->on('pets')->onDelete('cascade');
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
        Schema::dropIfExists('pet_pre_visit_plans');
    }
}
