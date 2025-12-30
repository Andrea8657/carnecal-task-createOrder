<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('documento')->nullable();
            $table->string('telefono')->nullable();
            $table->string('cargo')->nullable();
            $table->unsignedBigInteger('rol_id')->nullable()->after('id');

            $table->foreign('rol_id')->references('id')->on('roles');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['rol_id']);
            $table->dropColumn(['documento', 'telefono', 'cargo', 'rol_id']);
        });
    }
};
