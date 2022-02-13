<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InvoicePaymentPosted extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('invoices', 'payment_posted')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->boolean('payment_posted')->default(0)
                    ->after('ezy_vet_modified_at');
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
        if (Schema::hasColumn('invoices', 'payment_posted')) {
            Schema::table('invoices', function (Blueprint $table) {
                $table->dropColumn('payment_posted');
            });
        }
    }
}
