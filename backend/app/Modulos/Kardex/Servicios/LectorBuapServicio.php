<?php

// Ruta: backend/app/Modulos/Kardex/Servicios/LectorBuapServicio.php

namespace App\Modulos\Kardex\Servicios;

class LectorBuapServicio
{
    public function parsear(string $texto, array $columnasNrc = []): array
    {
        $periodos = [null, null];
        $filas = [];
        foreach (preg_split('/\R/u', $texto) as $numero => $linea) {
            if (preg_match_all('/(?:Primavera|Verano|Otoño)\s+20\d{2}/u', $linea, $encabezados)) {
                $periodos = [$encabezados[0][0], $encabezados[0][1] ?? null];
                $enProgreso = str_contains($linea, 'Carga en progreso');

                continue;
            }
            if (! preg_match('/\d{5}\s*[A-Z]{4}\s*\d{3}/u', $linea)) {
                continue;
            }
            $partes = preg_split('/(?=\d{5}\s*[A-Z]{4}\s*\d{3})/u', trim($linea), -1, PREG_SPLIT_NO_EMPTY);
            $partes = array_values(array_filter($partes, fn (string $parte): bool => (bool) preg_match('/^\d{5}\s*[A-Z]{4}/', $parte)));
            foreach ($partes as $posicion => $parte) {
                if (! preg_match('/^(?<nrc>\d{5})\s*(?<area>[A-Z]{4})\s*(?<clave>\d{3})\s*(?<seccion>[A-Z0-9]{3})(?<nombre>.+?)(?<creditos>\d{1,2}\.\d{2})(?<nota>\d{2}|AC|NP)?(?<recursamiento>R\d+)?(?=\s|$)/u', trim($parte), $datos)) {
                    throw new \RuntimeException('Se encontró una fila BUAP incompleta. Revisa el archivo antes de importarlo.');
                }
                $nrc = $datos['nrc'];
                $columna = isset($columnasNrc[$nrc]) && $columnasNrc[$nrc] !== []
                    ? array_shift($columnasNrc[$nrc]) : (count($partes) === 2 ? $posicion : ($periodos[1] === null ? 0 : null));
                $periodo = $columna === null ? null : $periodos[$columna];
                $nota = $datos['nota'] ?? '';
                $estado = 'POR REVISAR';
                if ($nota === 'AC') {
                    $estado = 'ACREDITADA';
                } elseif (is_numeric($nota) && (float) $nota >= 5 && (float) $nota <= 10) {
                    $estado = (float) $nota >= 6 ? 'APROBADA' : 'REPROBADA';
                } elseif ($nota === '' && ($enProgreso ?? false)) {
                    $estado = 'EN CURSO';
                }
                $filas[] = [
                    'numero_fila' => $numero + 1, 'nrc_detectado' => $nrc,
                    'clave_detectada' => $datos['area'].$datos['clave'],
                    'nombre_detectado' => trim($datos['nombre']),
                    'creditos_detectados' => $datos['creditos'],
                    'calificacion_detectada' => $nota === '' ? null : $nota,
                    'recursamiento_detectado' => $datos['recursamiento'] ?? null,
                    'periodo_detectado' => $periodo, 'estado_detectado' => $estado,
                    'texto_origen' => trim($datos[0]),
                ];
            }
        }
        if ($filas === []) {
            throw new \RuntimeException('No se encontraron materias legibles en el kardex BUAP.');
        }

        return $filas;
    }
}
