<?php
// Ruta: backend/database/migrations/2024_01_01_000001_crear_tabla_materias.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materias', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 10)->unique()->comment('Identificador corto de la materia, ej: P1, BD');
            $table->string('nombre', 100)->comment('Nombre completo de la materia');
            $table->unsignedTinyInteger('semestre')->comment('Semestre sugerido (referencia visual)');
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materias');
    }
};
