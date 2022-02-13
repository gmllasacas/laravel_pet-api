<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->string('type')->default('Other');
            $table->string('name')->nullable();
            $table->string('address');
            $table->string('address2');
            $table->string('city');
            $table->string('state_code', 2);
            $table->string('zip_code', 20);
            $table->string('longitude')->nullable();
            $table->string('latitude')->nullable();
            $table->boolean('main')->default(false);
            $table->boolean('active')->default(true);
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
        Schema::dropIfExists('user_addresses');
    }
}
