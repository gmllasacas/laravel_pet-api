<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PrescriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('prescriptions')) {
            Schema::create('prescriptions', function (Blueprint $table) {
                $table->id();
                $table->boolean('active')->default(1);
                $table->bigInteger('ezyvet_prescription_id')->nullable();
                $table->bigInteger('ezyvet_animal_id')->nullable();
                $table->bigInteger('ezyvet_consult_id')->nullable();
                $table->bigInteger('ezyvet_prescribing_vet_user_id')->nullable();
                $table->date('date_of_prescription')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('prescription_items')) {
            Schema::create('prescription_items', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('prescription_id')->index();
                $table->bigInteger('product_id')->nullable();
                $table->integer('qty')->default(0);
                $table->integer('remaining')->default(0);
                $table->string('instructions')->nullable();
                $table->date('date_start')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('prescriptions');

        Schema::dropIfExists('prescription_items');
    }
}
