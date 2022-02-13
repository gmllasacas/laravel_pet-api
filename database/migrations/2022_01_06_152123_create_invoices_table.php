<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->integer('ezyvet_contact_id')->nullable();
            $table->integer('ezyvet_consult_id')->nullable();
            $table->integer('ezyvet_animal_id')->nullable();
            $table->integer('code')->nullable();
            $table->double('subtotal')->nullable();
            $table->double('tax')->nullable();
            $table->boolean('includes_tax')->nullable();
            $table->integer('payment_terms_id')->nullable();
            $table->integer('date')->nullable();
            $table->integer('date_due')->nullable();
            $table->integer('date_approved')->nullable();
            $table->integer('approved_by')->nullable();
            $table->string('customer_reference_number')->nullable();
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
        Schema::dropIfExists('invoices');
    }
}
