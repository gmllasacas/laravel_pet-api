<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEzyvetFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        if (!Schema::hasColumn('users', 'ezyvet_contact_detail_email_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer('ezyvet_contact_detail_email_id')->nullable()->after('ezyvet_contact_code');
            });
        }

        if (!Schema::hasColumn('users', 'ezyvet_contact_detail_phone_number_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer('ezyvet_contact_detail_phone_number_id')->nullable()->after('ezyvet_contact_detail_email_id');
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
        if (Schema::hasColumn('users', 'ezyvet_contact_detail_email_id')) {
            Schema::table('users', function($table) {
                $table->dropColumn('ezyvet_contact_detail_email_id');
            });
        }

        if (Schema::hasColumn('users', 'ezyvet_contact_detail_phone_number_id')) {
            Schema::table('users', function($table) {
                $table->dropColumn('ezyvet_contact_detail_phone_number_id');
            });
        }
    }
}
