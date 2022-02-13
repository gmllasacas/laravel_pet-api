<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommunicationIdToInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('invoices', 'ezyvet_communication_id')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->integer('ezyvet_communication_id')->nullable()->after('ezyvet_animal_id');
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
        if (Schema::hasColumn('invoices', 'ezyvet_communication_id')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropColumn('ezyvet_communication_id');
            });
        }
    }
}
