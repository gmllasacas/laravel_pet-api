<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdToPetMembershipPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('pet_membership_plans', 'id')) {
            Schema::table('pet_membership_plans', function (Blueprint $table) {
                $table->id();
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
        if (Schema::hasColumn('pet_membership_plans', 'id')) {
            Schema::table('pet_membership_plans', function (Blueprint $table) {
                $table->dropColumn('id');
            });
        }
    }
}
