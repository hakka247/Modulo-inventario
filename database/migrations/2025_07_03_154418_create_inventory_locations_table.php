<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryLocationsTable extends Migration
{
    public function up(): void
    {
       Schema::create('inventory_locations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('warehouse_id')->constrained()->onDelete('cascade');
        $table->integer('rack');
        $table->integer('aisle');
        $table->integer('shelf');
        $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_locations');
    }
}
