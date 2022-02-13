<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceLinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_lines', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->integer('invoice_id')->unsigned();
            $table->integer('product_id')->unsigned();
            $table->integer('ezyvet_consult_id')->nullable();
            $table->integer('ezyvet_animal_id')->nullable();
            $table->integer('location_id')->nullable();
            $table->integer('staff_user_id')->unsigned();
            $table->string('name')->nullable();
            $table->double('quantity')->nullable();
            $table->double('discount')->nullable();
            $table->double('price')->nullable();
            $table->double('price_tax')->nullable();
            $table->double('standard_price')->nullable();
            $table->double('standard_price_tax')->nullable();
            $table->double('total')->nullable();
            $table->double('total_tax')->nullable();
            $table->double('tax_percent')->nullable();
            $table->string('tax_code', 2)->nullable();
            $table->string('status')->nullable();
            $table->integer('ownership_id')->nullable();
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
        Schema::dropIfExists('invoice_lines');
    }
}
