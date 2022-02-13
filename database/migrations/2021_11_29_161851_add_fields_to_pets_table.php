<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToPetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('pets', 'birthday')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->date('birthday')->nullable()->after('microchip_id');
            });
        }
        if (!Schema::hasColumn('pets', 'insurance')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->boolean('insurance')->default(false)->after('previous_vet');
            });
        }
        if (!Schema::hasColumn('pets', 'favorite_treat')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->string('favorite_treat')->nullable()->after('favorite_toy');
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
        if (Schema::hasColumn('pets', 'birthday')) {
            Schema::table('pets', function($table) {
                $table->dropColumn('birthday');
            });
        }
        if (Schema::hasColumn('pets', 'insurance')) {
            Schema::table('pets', function($table) {
                $table->dropColumn('insurance');
            });
        }
        if (Schema::hasColumn('pets', 'favorite_treat')) {
            Schema::table('pets', function($table) {
                $table->dropColumn('favorite_treat');
            });
        }
    }
}
