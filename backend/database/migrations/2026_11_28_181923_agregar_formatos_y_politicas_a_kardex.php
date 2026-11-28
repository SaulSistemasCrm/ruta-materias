<?php

// Ruta: backend/database/migrations/2026_11_28_181923_agregar_formatos_y_politicas_a_kardex.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mapas_curriculares', function (Blueprint $tabla): void {
            $tabla->boolean('es_demostracion')->default(false);
            $tabla->boolean('prerrequisitos_verificados')->default(false);
            $tabla->decimal('escala_maxima', 5, 2)->default(100);
            $tabla->decimal('minima_aprobatoria', 5, 2)->default(70);
        });
        DB::table('mapas_curriculares')->where('version', 'SIS-DEMO-01')->update(['es_demostracion' => true, 'prerrequisitos_verificados' => true]);
        Schema::table('materias', fn (Blueprint $tabla) => $tabla->decimal('creditos', 6, 2)->nullable());
        DB::table('materias')->whereIn('mapa_curricular_id', DB::table('mapas_curriculares')->where('version', 'SIS-DEMO-01')->select('id'))->update(['creditos' => 6]);
        Schema::table('documentos_kardex', fn (Blueprint $tabla) => $tabla->string('formato', 30)->default('KARDEX-DEMO-01'));
        Schema::table('registros_kardex', function (Blueprint $tabla): void {
            $tabla->string('nrc_detectado', 10)->nullable();
            $tabla->string('recursamiento_detectado', 10)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('registros_kardex', fn (Blueprint $tabla) => $tabla->dropColumn(['nrc_detectado', 'recursamiento_detectado']));
        Schema::table('documentos_kardex', fn (Blueprint $tabla) => $tabla->dropColumn('formato'));
        Schema::table('materias', fn (Blueprint $tabla) => $tabla->dropColumn('creditos'));
        Schema::table('mapas_curriculares', fn (Blueprint $tabla) => $tabla->dropColumn(['es_demostracion', 'prerrequisitos_verificados', 'escala_maxima', 'minima_aprobatoria']));
    }
};
