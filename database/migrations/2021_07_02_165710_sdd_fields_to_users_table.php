<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SddFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('users', 'name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('name', 'first_name');
            });
        }

        if (!Schema::hasColumn('users', 'last_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('last_name')->nullable()->after('first_name');
            });
        }

        if (!Schema::hasColumn('users', 'phone_number')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone_number', 20)->nullable()->after('email');
            });
        }

        if (!Schema::hasColumn('users', 'accepts_legal')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('accepts_legal')->default(false)->after('remember_token');
            });
        }

        if (!Schema::hasColumn('users', 'accepts_sms')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('accepts_sms')->default(false)->after('accepts_legal');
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
        if (Schema::hasColumn('users', 'first_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('first_name', 'name');
            });
        }

        if (Schema::hasColumn('users', 'last_name')) {
            Schema::table('users', function($table) {
                $table->dropColumn('last_name');
            });
        }

        if (Schema::hasColumn('users', 'phone_number')) {
            Schema::table('users', function($table) {
                $table->dropColumn('phone_number');
            });
        }

        if (Schema::hasColumn('users', 'accepts_legal')) {
            Schema::table('users', function($table) {
                $table->dropColumn('accepts_legal');
            });
        }

        if (Schema::hasColumn('users', 'accepts_sms')) {
            Schema::table('users', function($table) {
                $table->dropColumn('accepts_sms');
            });
        }
    }
}
