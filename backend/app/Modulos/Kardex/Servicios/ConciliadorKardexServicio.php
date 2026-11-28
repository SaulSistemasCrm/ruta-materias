<?php

// Ruta: backend/app/Modulos/Kardex/Servicios/ConciliadorKardexServicio.php

namespace App\Modulos\Kardex\Servicios;

use App\Modulos\Materias\Modelos\MapaCurricular;
use App\Modulos\Materias\Modelos\Materia;
use Illuminate\Support\Str;

class ConciliadorKardexServicio
{
    public function conciliar(array $filas, int $mapaId): array
    {
        $mapa = MapaCurricular::findOrFail($mapaId);
        $materias = Materia::where('mapa_curricular_id', $mapaId)->get();

        return array_map(function (array $fila) use ($materias, $mapa): array {
            $materia = $materias->firstWhere('codigo', strtoupper(trim($fila['clave_detectada'] ?? '')));
            $conciliacion = 'reconocida';
            if (! $materia) {
                $nombre = Str::lower(Str::ascii(trim($fila['nombre_detectado'] ?? '')));
                $materia = $materias->first(fn (Materia $candidata): bool => Str::lower(Str::ascii($candidata->nombre)) === $nombre);
                $conciliacion = $materia ? 'requiere_revision' : 'sin_correspondencia';
            }
            $estado = 'pendiente';
            if ($conciliacion === 'reconocida') {
                $etiqueta = Str::upper(Str::ascii(trim($fila['estado_detectado'] ?? '')));
                $nota = $fila['calificacion_detectada'];
                if ((($etiqueta === 'APROBADA' && is_numeric($nota) && $nota >= $mapa->minima_aprobatoria && $nota <= $mapa->escala_maxima) || ($mapa->version === 'BUAP-LCC-KARDEX' && $etiqueta === 'ACREDITADA' && $nota === 'AC'))) {
                    $estado = 'aprobada';
                } elseif (in_array($etiqueta, ['NO CURSADA', 'EN CURSO', 'NO PRESENTO'], true)
                    || ($etiqueta === 'REPROBADA' && is_numeric($nota) && $nota >= 0 && $nota < $mapa->minima_aprobatoria)) {
                    $estado = 'no_acreditada';
                }
            }

            return array_merge($fila, ['materia_id' => $materia?->id,
                'estado_conciliacion' => $conciliacion, 'estado_importacion' => $estado]);
        }, $filas);
    }
}
