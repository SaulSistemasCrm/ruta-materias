<?php
// Ruta: backend/database/migrations/2024_01_03_000003_agregar_usuario_a_historiales.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('historiales', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_id')->nullable()->after('id')
                ->comment('Usuario propietario del historial');
            $table->foreign('usuario_id')
                ->references('id')->on('usuarios')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('historiales', function (Blueprint $table) {
            $table->dropForeign(['usuario_id']);
            $table->dropColumn('usuario_id');
        });
    }
};
