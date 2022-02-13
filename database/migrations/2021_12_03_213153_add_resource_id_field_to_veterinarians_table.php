<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddResourceIdFieldToVeterinariansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('veterinarians', 'resource_id')) {
            Schema::table('veterinarians', function (Blueprint $table) {
                $table->bigInteger('resource_id')->nullable()->after('id');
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
        if (Schema::hasColumn('veterinarians', 'resource_id')) {
            Schema::table('veterinarians', function(Blueprint $table) {
                $table->dropColumn('resource_id');
            });
        }
    }
}
