<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->boolean('active')->default(1);
                $table->bigInteger('ezyvet_product_id')->nullable();
                $table->string('name')->nullable();
                $table->string('code')->nullable();
                $table->bigInteger('product_group_id')->nullable();
                $table->text('description')->nullable();
                $table->text('warning')->nullable();
                $table->boolean('is_sold')->default(0);
                $table->boolean('is_purchased')->default(0);
                $table->boolean('is_container')->default(0);
                $table->string('product_identifier')->nullable();
                $table->string('product_schedule_or_class')->nullable();
                $table->boolean('is_derived_price')->default(0);
                $table->string('type')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('product_groups')) {
            Schema::create('product_groups', function (Blueprint $table) {
                $table->id();
                $table->boolean('active')->default(1);
                $table->bigInteger('ezyvet_group_id')->nullable();
                $table->string('name')->nullable();
                $table->text('description')->nullable();
                $table->timestamps();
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
        Schema::dropIfExists('products');

        Schema::dropIfExists('product_groups');
    }
}
