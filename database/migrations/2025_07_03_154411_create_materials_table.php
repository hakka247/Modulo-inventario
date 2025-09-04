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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->integer('quantity')->default(0);
            $table->decimal('cost', 10, 2); // Usamos decimal para valores monetarios
            $table->text('description')->nullable(); // Si decides usar descripción

            // Relaciones foráneas
            $table->foreignId('material_category_id')->constrained('material_categories')->onDelete('cascade');
            $table->foreignId('unit_id')->constrained('units')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
