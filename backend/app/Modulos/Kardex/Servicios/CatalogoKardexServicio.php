<?php

// Ruta: backend/app/Modulos/Kardex/Servicios/CatalogoKardexServicio.php

namespace App\Modulos\Kardex\Servicios;

use App\Modulos\Materias\Modelos\MapaCurricular;
use App\Modulos\Materias\Modelos\Materia;
use Illuminate\Support\Facades\DB;

class CatalogoKardexServicio
{
    public function preparar(string $formato, array $filas): MapaCurricular
    {
        if ($formato === 'KARDEX-DEMO-01') {
            return MapaCurricular::where('version', 'SIS-DEMO-01')->firstOrFail();
        }

        return DB::transaction(function () use ($filas): MapaCurricular {
            $mapa = MapaCurricular::firstOrCreate(['version' => 'BUAP-LCC-KARDEX'], [
                'nombre' => 'Ciencias de la Computación - materias del kardex', 'institucion' => 'BUAP', 'activo' => true,
                'es_demostracion' => false, 'prerrequisitos_verificados' => false, 'escala_maxima' => 10, 'minima_aprobatoria' => 6,
            ]);
            foreach ($filas as $fila) {
                Materia::firstOrCreate(['codigo' => $fila['clave_detectada'], 'mapa_curricular_id' => $mapa->id], [
                    'nombre' => $fila['nombre_detectado'], 'semestre' => 0, 'creditos' => (float) $fila['creditos_detectados'],
                ]);
            }
            $relaciones = [
                'desarrollo-web' => ['CCOS700', 'CCOS600', 'CCOS262', 'CCOS602', 'ISCO200'],
                'datos-ia' => ['ICCS257', 'CCOS258', 'CCOS251', 'CCOS262'],
                'desarrollo-software' => ['CCOS013', 'ISCO201', 'ISCO200', 'CCOS601', 'CCOS616'],
            ];
            foreach ($relaciones as $clave => $codigos) {
                $objetivoId = DB::table('objetivos_profesionales')->where('clave', $clave)->value('id');
                if (! $objetivoId) {
                    continue;
                }
                foreach (Materia::where('mapa_curricular_id', $mapa->id)->whereIn('codigo', $codigos)->get() as $materia) {
                    DB::table('materias_por_objetivo')->updateOrInsert(['objetivo_id' => $objetivoId, 'materia_id' => $materia->id],
                        ['explicacion' => 'Materia relacionada con esta orientación por su contenido. Relación de ejemplo, no requisito laboral oficial.']);
                }
            }

            return $mapa;
        });
    }
}
