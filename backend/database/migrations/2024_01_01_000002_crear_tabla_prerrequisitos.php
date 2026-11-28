<?php
// Ruta: backend/database/migrations/2024_01_01_000002_crear_tabla_prerrequisitos.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prerrequisitos', function (Blueprint $table) {
            $table->unsignedBigInteger('materia_id')->comment('Materia que tiene el prerrequisito');
            $table->unsignedBigInteger('prerrequisito_id')->comment('Materia requerida');

            $table->primary(['materia_id', 'prerrequisito_id']);

            $table->foreign('materia_id')
                ->references('id')->on('materias')
                ->onDelete('cascade');

            $table->foreign('prerrequisito_id')
                ->references('id')->on('materias')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prerrequisitos');
    }
};
