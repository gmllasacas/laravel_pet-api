<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAuthorizeFieldsToPetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('pets', 'is_secondary_authorized_person')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->boolean('is_secondary_authorized_person')->default(false)->after('ezyvet_animal_code');
            });
        }

        if (!Schema::hasColumn('pets', 'secondary_authorized_person_name')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->string('secondary_authorized_person_name')->nullable()->after('is_secondary_authorized_person');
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
        if (Schema::hasColumn('pets', 'is_secondary_authorized_person')) {
            Schema::table('pets', function(Blueprint $table) {
                $table->dropColumn('is_secondary_authorized_person');
            });
        }

        if (Schema::hasColumn('pets', 'secondary_authorized_person_name')) {
            Schema::table('pets', function(Blueprint $table) {
                $table->dropColumn('secondary_authorized_person_name');
            });
        }
    }
}
