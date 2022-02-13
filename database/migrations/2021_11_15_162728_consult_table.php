<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ConsultTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('consults')) {
            Schema::create('consults', function (Blueprint $table) {
                $table->id();
                $table->boolean('active')->default(1);
                $table->bigInteger('ezyvet_consult_id')->nullable();
                $table->bigInteger('ezyvet_ownership_id')->nullable();
                $table->bigInteger('ezyvet_animal_id')->nullable();
                $table->bigInteger('ezyvet_vet_id')->nullable();
                $table->string('code')->nullable();
                $table->date('date')->nullable();
                $table->text('description')->nullable();
                $table->bigInteger('ezyvet_referring_vet_contact_id')->nullable();
                $table->bigInteger('ezyvet_referring_clinic_id')->nullable();
                $table->json('ezyvet_presenting_problem_link_list')->nullable();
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
        Schema::dropIfExists('consults');
    }
}
