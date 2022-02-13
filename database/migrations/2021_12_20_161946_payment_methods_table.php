<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PaymentMethodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('pj_payment_methods')) {
            Schema::create('pj_payment_methods', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('user_id')->index();
                $table->integer('vault_id')->nullable();
                $table->string('type')->nullable();
                $table->string('account_type')->nullable();
                $table->string('last_four')->nullable();
                $table->string('expiration_date')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasColumn('users', 'payjunction_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer('payjunction_id')->nullable()->after('ezyvet_contact_code');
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
        Schema::dropIfExists('pj_payment_methods');

        if (Schema::hasColumn('users', 'payjunction_id')) {
            Schema::table('users', function(Blueprint $table) {
                $table->dropColumn('payjunction_id');
            });
        }
    }
}
