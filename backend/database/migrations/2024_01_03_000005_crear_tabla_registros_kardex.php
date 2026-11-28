<?php
// Ruta: backend/database/migrations/2024_01_03_000005_crear_tabla_registros_kardex.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros_kardex', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('documento_id')->comment('Documento del que se extrajo');
            $table->unsignedBigInteger('materia_id')->nullable()
                ->comment('Materia del catálogo si fue reconocida');

            // Datos extraídos del documento
            $table->string('clave_detectada', 30)->nullable();
            $table->string('nombre_detectado', 200)->nullable();
            $table->string('calificacion_detectada', 20)->nullable();
            $table->string('estado_detectado', 50)->nullable();
            $table->string('periodo_detectado', 30)->nullable();
            $table->string('creditos_detectados', 10)->nullable();

            // Resultado de la conciliación
            $table->string('estado_conciliacion', 30)->default('sin_correspondencia')
                ->comment('reconocida | requiere_revision | sin_correspondencia');
            $table->string('estado_importacion', 30)->default('pendiente')
                ->comment('pendiente | aprobada | excluida | ambigua');
            $table->boolean('excluida')->default(false)
                ->comment('true si el usuario la excluyó explícitamente');

            $table->unsignedSmallInteger('numero_fila')->nullable()
                ->comment('Número de fila en el texto extraído');

            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('documento_id')
                ->references('id')->on('documentos_kardex')
                ->onDelete('cascade');

            $table->foreign('materia_id')
                ->references('id')->on('materias')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_kardex');
    }
};
