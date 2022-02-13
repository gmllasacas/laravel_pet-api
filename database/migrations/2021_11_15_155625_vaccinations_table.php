<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class VaccinationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('vaccinations')) {
            Schema::create('vaccinations', function (Blueprint $table) {
                $table->id();
                $table->boolean('active')->default(1);
                $table->bigInteger('ezyvet_vaccination_id')->nullable();
                $table->bigInteger('ezyvet_vet_id')->nullable();
                $table->bigInteger('ezyvet_consult_id')->nullable();
                $table->bigInteger('product_id')->nullable();
                $table->bigInteger('ezyvet_animal_id')->nullable();
                $table->integer('qty')->default(0);
                $table->text('description')->nullable();
                $table->text('notes')->nullable();
                $table->date('date_of_administration')->nullable();
                $table->date('date_of_next_administration')->nullable();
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
        Schema::dropIfExists('vaccinations');
    }
}
