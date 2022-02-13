<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeFieldInPetTraitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('pet_traits', 'value')) {
            Schema::table('pet_traits', function(Blueprint $table) {
                $table->dropColumn('value');
            });
        }

        if (Schema::hasColumn('pet_traits', 'id')) {
            Schema::disableForeignKeyConstraints();
            Schema::table('pet_traits', function(Blueprint $table) {
                $table->unsignedBigInteger('id')->change();
            });
            Schema::enableForeignKeyConstraints();
        }

        if (!Schema::hasColumn('pet_traits', 'name')) {
            Schema::table('pet_traits', function (Blueprint $table) {
                $table->string('name')->nullable()->after('id');
            });
        }

        if (!Schema::hasColumn('pet_traits', 'type')) {
            Schema::table('pet_traits', function (Blueprint $table) {
                $table->string('type', 50)->nullable()->after('name');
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
        if (Schema::hasColumn('pet_traits', 'name')) {
            Schema::table('pet_traits', function(Blueprint $table) {
                $table->dropColumn('name');
            });
        }

        if (Schema::hasColumn('pet_traits', 'type')) {
            Schema::table('pet_traits', function(Blueprint $table) {
                $table->dropColumn('type');
            });
        }

        if (!Schema::hasColumn('pet_traits', 'value')) {
            Schema::table('pet_traits', function (Blueprint $table) {
                $table->string('value')->nullable()->after('id');
            });
        }
    }
}
