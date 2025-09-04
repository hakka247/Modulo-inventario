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
        Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->unsignedBigInteger('category_id');
        $table->unsignedBigInteger('supplier_id');
        $table->text('description')->nullable();
        $table->decimal('purchase_price', 15, 2);
        $table->decimal('sale_price', 15, 2);
        $table->integer('quantity');
        $table->decimal('cost', 15, 2); // Este campo causa error si no recibe valor
        $table->timestamps();
        });

    }

    /** 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
