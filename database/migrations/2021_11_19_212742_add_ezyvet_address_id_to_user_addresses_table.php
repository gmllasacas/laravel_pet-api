<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEzyvetAddressIdToUserAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('user_addresses', 'ezyvet_address_id')) {
            Schema::table('user_addresses', function (Blueprint $table) {
                $table->bigInteger('ezyvet_address_id')->nullable()->after('main');
            });
        }

        if (Schema::hasColumn('user_addresses', 'address2')) {
            Schema::table('user_addresses', function(Blueprint $table) {
                $table->string('address2')->nullable()->change();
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
        if (Schema::hasColumn('user_addresses', 'ezyvet_address_id')) {
            Schema::table('user_addresses', function(Blueprint $table) {
                $table->dropColumn('ezyvet_address_id');
            });
        }
    }
}
