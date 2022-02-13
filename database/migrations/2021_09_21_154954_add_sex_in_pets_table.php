<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSexInPetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('pets', 'species')) {
            Schema::table('pets', function($table) {
                $table->dropColumn('species');
            });
        }
        if (Schema::hasColumn('pets', 'breed')) {
            Schema::table('pets', function($table) {
                $table->dropColumn('breed');
            });
        }
        if (!Schema::hasColumn('pets', 'pet_specie_id')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->integer('pet_specie_id')->nullable()->after('name');
            });
        }
        if (!Schema::hasColumn('pets', 'pet_breed_id')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->integer('pet_breed_id')->nullable()->after('pet_specie_id');
            });
        }
        if (!Schema::hasColumn('pets', 'pet_sex_id')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->integer('pet_sex_id')->nullable()->after('pet_breed_id');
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
        if (Schema::hasColumn('pets', 'pet_specie_id')) {
            Schema::table('pets', function($table) {
                $table->dropColumn('pet_specie_id');
            });
        }
        if (Schema::hasColumn('pets', 'pet_breed_id')) {
            Schema::table('pets', function($table) {
                $table->dropColumn('pet_breed_id');
            });
        }
        if (Schema::hasColumn('pets', 'pet_sex_id')) {
            Schema::table('pets', function($table) {
                $table->dropColumn('pet_sex_id');
            });
        }
        if (!Schema::hasColumn('pets', 'species')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->string('species')->nullable()->after('name');
            });
        }
        if (!Schema::hasColumn('pets', 'breed')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->string('breed')->nullable()->after('pet_specie_id');
            });
        }
    }
}
