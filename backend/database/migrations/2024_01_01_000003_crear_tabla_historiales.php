<?php
// Ruta: backend/database/migrations/2024_01_01_000003_crear_tabla_historiales.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historiales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->comment('Nombre descriptivo del historial');
            $table->string('descripcion', 255)->nullable()->comment('Descripción opcional');
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historiales');
    }
};
