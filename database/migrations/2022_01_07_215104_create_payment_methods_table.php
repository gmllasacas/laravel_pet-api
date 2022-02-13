<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentMethodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('name')->nullable();
            $table->boolean('uses_eftpos_machine')->default(false);
            $table->string('type')->nullable();
            $table->double('commission_rate')->nullable();
            $table->double('surcharge_amount')->nullable();
            $table->string('surcharge_type')->nullable();
            $table->integer('ezyvet_created_at')->nullable();
            $table->integer('ezyvet_modified_at')->nullable();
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
        Schema::dropIfExists('payment_methods');
    }
}
