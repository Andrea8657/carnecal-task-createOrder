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
        Schema::table('orders', function (Blueprint $table) {
            // Añadimos la columna para el ID del usuario.
            // La hacemos nullable por si hay pedidos antiguos sin usuario asignado.
            // El 'after' es para ordenar la columna en la tabla, es opcional.
            $table->foreignId('user_id')->nullable()->constrained('users')->after('client_id');

            // Añadimos la columna para el estado del pedido.
            $table->string('status', 50)->default('pending')->after('total');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Esto es para poder revertir la migración.
            // Es importante quitar primero la clave foránea.
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->dropColumn('status');
        });
    }
};