<?php

// Ruta: backend/database/migrations/2026_11_28_174421_crear_tablas_planes_profesionales.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('historiales', function (Blueprint $tabla): void {
            $tabla->foreignId('mapa_curricular_id')->nullable()->constrained('mapas_curriculares');
            $tabla->unique(['usuario_id', 'mapa_curricular_id']);
        });
        Schema::table('documentos_kardex', function (Blueprint $tabla): void {
            $tabla->foreignId('mapa_curricular_id')->nullable()->constrained('mapas_curriculares');
            $tabla->json('resultado_confirmacion')->nullable();
        });
        Schema::table('registros_kardex', function (Blueprint $tabla): void {
            $tabla->text('texto_origen')->nullable();
            $tabla->string('calificacion_corregida', 20)->nullable();
        });
        Schema::create('objetivos_profesionales', function (Blueprint $tabla): void {
            $tabla->id();
            $tabla->string('clave')->unique();
            $tabla->string('nombre');
            $tabla->text('descripcion');
        });
        Schema::create('materias_por_objetivo', function (Blueprint $tabla): void {
            $tabla->foreignId('objetivo_id')->constrained('objetivos_profesionales');
            $tabla->foreignId('materia_id')->constrained('materias');
            $tabla->text('explicacion');
            $tabla->primary(['objetivo_id', 'materia_id']);
        });
        Schema::create('planes_academicos', function (Blueprint $tabla): void {
            $tabla->id();
            $tabla->foreignId('usuario_id')->constrained('usuarios');
            $tabla->foreignId('historial_id')->constrained('historiales');
            $tabla->foreignId('objetivo_id')->constrained('objetivos_profesionales');
            $tabla->unsignedTinyInteger('limite');
            $tabla->json('resultado');
            $tabla->timestamp('creado_en')->useCurrent();
            $tabla->timestamp('actualizado_en')->useCurrent();
        });
        Schema::create('etapas_plan', function (Blueprint $tabla): void {
            $tabla->id();
            $tabla->foreignId('plan_id')->constrained('planes_academicos')->cascadeOnDelete();
            $tabla->unsignedSmallInteger('numero');
            $tabla->unique(['plan_id', 'numero']);
        });
        Schema::create('materias_por_etapa', function (Blueprint $tabla): void {
            $tabla->foreignId('etapa_id')->constrained('etapas_plan')->cascadeOnDelete();
            $tabla->foreignId('materia_id')->constrained('materias');
            $tabla->string('relacion');
            $tabla->text('explicacion');
            $tabla->primary(['etapa_id', 'materia_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materias_por_etapa');
        Schema::dropIfExists('etapas_plan');
        Schema::dropIfExists('planes_academicos');
        Schema::dropIfExists('materias_por_objetivo');
        Schema::dropIfExists('objetivos_profesionales');
        Schema::table('registros_kardex', fn (Blueprint $tabla) => $tabla->dropColumn(['texto_origen', 'calificacion_corregida']));
        Schema::table('documentos_kardex', function (Blueprint $tabla): void {
            $tabla->dropConstrainedForeignId('mapa_curricular_id');
            $tabla->dropColumn('resultado_confirmacion');
        });
        Schema::table('historiales', function (Blueprint $tabla): void {
            $tabla->dropUnique(['usuario_id', 'mapa_curricular_id']);
            $tabla->dropConstrainedForeignId('mapa_curricular_id');
        });
    }
};
