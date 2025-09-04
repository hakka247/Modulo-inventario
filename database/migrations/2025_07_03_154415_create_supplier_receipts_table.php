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
        Schema::create('supplier_receipts', function (Blueprint $table) {
           $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->foreignId('order_id')->constrained('orders');
            $table->string('invoice_number', 50);
            $table->dateTime('receipt_date');
            $table->string('status', 50);
            $table->string('notes', 250)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_receipts');
    }
};
