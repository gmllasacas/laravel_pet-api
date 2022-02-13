<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusFieldToPetMembershipPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('pet_membership_plans', 'active')) {
            Schema::table('pet_membership_plans', function (Blueprint $table) {
                $table->dropColumn('active');
            });
        }

        if (!Schema::hasColumn('pet_membership_plans', 'status')) {
            Schema::table('pet_membership_plans', function (Blueprint $table) {
                $table->string('status')->nullable()->after('membership_plan_id');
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
        if (Schema::hasColumn('pet_membership_plans', 'status')) {
            Schema::table('pet_membership_plans', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }

        if (!Schema::hasColumn('pet_membership_plans', 'active')) {
            Schema::table('pet_membership_plans', function (Blueprint $table) {
                $table->boolean('active')->default(false)->after('membership_plan_id');
            });
        }
    }
}
