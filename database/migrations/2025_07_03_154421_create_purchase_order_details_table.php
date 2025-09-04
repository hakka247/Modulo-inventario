<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('purchase_order_details', function (Blueprint $table) {
          $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('material_id');
            $table->unsignedBigInteger('supplier_id');

            $table->primary(['order_id', 'material_id', 'supplier_id']);

            $table->foreign('material_id')->references('id')->on('materials');
            $table->foreign('supplier_id')->references('id')->on('suppliers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_details');
    }
};
