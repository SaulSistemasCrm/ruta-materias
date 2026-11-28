<?php
// Ruta: backend/database/migrations/2024_01_03_000004_crear_tabla_documentos_kardex.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos_kardex', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('usuario_id')->comment('Usuario propietario');
            $table->string('nombre_original', 255)->comment('Nombre del archivo al subirlo');
            $table->string('ruta_almacenamiento', 500)->comment('Ruta interna en storage');
            $table->unsignedInteger('tamano_bytes')->comment('Tamaño en bytes');
            $table->string('estado', 30)->default('recibido')
                ->comment('recibido | procesando | extraido | confirmado | error');
            $table->text('error_mensaje')->nullable()->comment('Descripción del error si aplica');
            $table->timestamp('procesado_en')->nullable();
            $table->timestamp('confirmado_en')->nullable();
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('usuario_id')
                ->references('id')->on('usuarios')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos_kardex');
    }
};
