<?php
// Ruta: backend/database/migrations/2024_01_03_000002_agregar_mapa_a_materias.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materias', function (Blueprint $table) {
            $table->unsignedBigInteger('mapa_curricular_id')->nullable()->after('id')
                ->comment('Mapa al que pertenece la materia');
            $table->foreign('mapa_curricular_id')
                ->references('id')->on('mapas_curriculares')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('materias', function (Blueprint $table) {
            $table->dropForeign(['mapa_curricular_id']);
            $table->dropColumn('mapa_curricular_id');
        });
    }
};
