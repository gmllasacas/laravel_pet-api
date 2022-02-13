<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEzyvetIdToPetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('pets', 'ezyvet_animal_id')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->integer('ezyvet_animal_id')->nullable()->after('photo_url');
            });
        }
        if (!Schema::hasColumn('pets', 'ezyvet_animal_code')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->integer('ezyvet_animal_code')->nullable()->after('ezyvet_animal_id');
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
        if (Schema::hasColumn('pets', 'ezyvet_animal_id')) {
            Schema::table('pets', function($table) {
                $table->dropColumn('ezyvet_animal_id');
            });
        }
        if (Schema::hasColumn('pets', 'ezyvet_animal_code')) {
            Schema::table('pets', function($table) {
                $table->dropColumn('ezyvet_animal_code');
            });
        }
    }
}
