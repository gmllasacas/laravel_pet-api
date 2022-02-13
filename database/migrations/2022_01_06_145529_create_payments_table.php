<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->integer('ezyvet_contact_id')->nullable();
            $table->string('details')->nullable();
            $table->double('amount')->nullable();
            $table->integer('date')->nullable();
            $table->double('available')->nullable();
            $table->double('allocated')->nullable();
            $table->double('cash_amount')->nullable();
            $table->double('cash_change')->nullable();
            $table->double('rounding_factor')->nullable();
            $table->string('comments')->nullable();
            $table->integer('method')->nullable();
            $table->integer('ownership_id')->nullable();
            $table->string('status')->nullable();
            $table->boolean('active')->default(true);
            $table->integer('ezy_vet_created_at')->nullable();
            $table->integer('ezy_vet_modified_at')->nullable();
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
        Schema::dropIfExists('payments');
    }
}
