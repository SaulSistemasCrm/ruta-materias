<?php
// Ruta: backend/database/migrations/2024_01_03_000001_crear_tabla_mapas_curriculares.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mapas_curriculares', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150)->comment('Nombre del plan de estudios');
            $table->string('institucion', 150)->nullable()->comment('Institución educativa');
            $table->string('version', 20)->nullable()->comment('Versión o generación del plan');
            $table->boolean('activo')->default(true);
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mapas_curriculares');
    }
};
