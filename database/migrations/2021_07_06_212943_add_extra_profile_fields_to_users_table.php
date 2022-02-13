<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraProfileFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('users', 'image')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('image')->nullable()->after('role');
            });
        }

        if (!Schema::hasColumn('users', 'address')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('address')->nullable()->after('phone_number');
            });
        }

        if (!Schema::hasColumn('users', 'apartment')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('apartment')->nullable()->after('address');
            });
        }

        if (!Schema::hasColumn('users', 'city')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('city')->nullable()->after('apartment');
            });
        }

        if (!Schema::hasColumn('users', 'state_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('state_code', 2)->nullable()->after('city');
            });
        }

        if (!Schema::hasColumn('users', 'zip_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('zip_code', 20)->nullable()->after('state_code');
            });
        }

        if (!Schema::hasColumn('users', 'preferred_location')) {
            Schema::table('users', function (Blueprint $table) {
                $table->bigInteger('preferred_location')->nullable()->after('zip_code');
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
        if (Schema::hasColumn('users', 'image')) {
            Schema::table('users', function ($table) {
                $table->dropColumn('image');
            });
        }

        if (Schema::hasColumn('users', 'address')) {
            Schema::table('users', function ($table) {
                $table->dropColumn('address');
            });
        }

        if (Schema::hasColumn('users', 'apartment')) {
            Schema::table('users', function ($table) {
                $table->dropColumn('apartment');
            });
        }

        if (!Schema::hasColumn('users', 'city')) {
            Schema::table('users', function ($table) {
                $table->dropColumn('city');
            });
        }

        if (!Schema::hasColumn('users', 'state_code')) {
            Schema::table('users', function ($table) {
                $table->dropColumn('state_code');
            });
        }

        if (!Schema::hasColumn('users', 'zip_code')) {
            Schema::table('users', function ($table) {
                $table->dropColumn('zip_code');
            });
        }

        if (!Schema::hasColumn('users', 'preferred_location')) {
            Schema::table('users', function ($table) {
                $table->dropColumn('preferred_location');
            });
        }
    }
}
