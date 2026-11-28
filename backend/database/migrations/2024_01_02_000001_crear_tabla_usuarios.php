<?php
// Ruta: backend/database/migrations/2024_01_02_000001_crear_tabla_usuarios.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->comment('Nombre completo del usuario');
            $table->string('correo', 191)->unique()->comment('Correo electrónico');
            $table->string('contrasena')->comment('Contraseña hasheada');
            $table->timestamp('correo_verificado_en')->nullable();
            $table->rememberToken();
            $table->timestamp('creado_en')->useCurrent();
            $table->timestamp('actualizado_en')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
