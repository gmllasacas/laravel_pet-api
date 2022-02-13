<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEzyvetIdToUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('users', 'ezyvet_contact_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer('ezyvet_contact_id')->nullable()->after('accepts_sms');
            });
        }

        if (!Schema::hasColumn('users', 'ezyvet_contact_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('ezyvet_contact_code', 50)->nullable()->after('ezyvet_contact_id');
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
        if (Schema::hasColumn('users', 'ezyvet_contact_id')) {
            Schema::table('users', function($table) {
                $table->dropColumn('ezyvet_contact_id');
            });
        }

        if (Schema::hasColumn('users', 'ezyvet_contact_code')) {
            Schema::table('users', function($table) {
                $table->dropColumn('ezyvet_contact_code');
            });
        }
    }
}
