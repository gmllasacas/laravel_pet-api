<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangePreVisitFieldFromAttachmentToCommunication extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('pet_pre_visit_plans', 'ezyvet_attachment_id')) {
            Schema::table('pet_pre_visit_plans', function (Blueprint $table) {
                $table->renameColumn('ezyvet_attachment_id', 'ezyvet_communication_id');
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
        if (Schema::hasColumn('pet_pre_visit_plans', 'ezyvet_communication_id')) {
            Schema::table('pet_pre_visit_plans', function (Blueprint $table) {
                $table->renameColumn('ezyvet_communication_id', 'ezyvet_attachment_id');
            });
        }
    }
}
