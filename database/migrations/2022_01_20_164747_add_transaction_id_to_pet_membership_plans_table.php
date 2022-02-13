<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTransactionIdToPetMembershipPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('pet_membership_plans', 'transaction_id')) {
            Schema::table('pet_membership_plans', function (Blueprint $table) {
                $table->integer('transaction_id')->nullable()->after('membership_plan_id');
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
        if (Schema::hasColumn('pet_membership_plans', 'transaction_id')) {
            Schema::table('pet_membership_plans', function (Blueprint $table) {
                $table->dropColumn('transaction_id');
            });
        }
    }
}
