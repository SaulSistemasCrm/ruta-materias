<?php
// Ruta: backend/database/migrations/2024_01_01_000004_crear_tabla_materias_aprobadas.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materias_aprobadas', function (Blueprint $table) {
            $table->unsignedBigInteger('historial_id');
            $table->unsignedBigInteger('materia_id');
            $table->timestamp('aprobado_en')->useCurrent()->comment('Fecha en que se marcó como aprobada');

            $table->primary(['historial_id', 'materia_id']);

            $table->foreign('historial_id')
                ->references('id')->on('historiales')
                ->onDelete('cascade');

            $table->foreign('materia_id')
                ->references('id')->on('materias')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materias_aprobadas');
    }
};
