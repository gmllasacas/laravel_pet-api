<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNotesFieldToPetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('pets', 'notes')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->text('notes')->nullable()->after('photo_url');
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
        if (Schema::hasColumn('pets', 'notes')) {
            Schema::table('pets', function($table) {
                $table->dropColumn('notes');
            });
        }
    }
}
