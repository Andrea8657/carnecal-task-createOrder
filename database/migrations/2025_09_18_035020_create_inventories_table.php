<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->decimal('valor_total', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('inventory_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_id')->constrained('inventories')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->decimal('peso_total', 12, 3);     // kilos (o la unidad que usas)
            $table->decimal('precio_venta', 12, 2);   // precio por kilo/unidad
            $table->decimal('valor_total', 12, 2);    // calculado = peso_total * precio_venta
            $table->timestamps();

            $table->index(['inventory_id', 'product_id', 'location_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_products');
        Schema::dropIfExists('inventories');
    }
};