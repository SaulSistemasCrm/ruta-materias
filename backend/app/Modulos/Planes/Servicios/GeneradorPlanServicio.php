<?php

// Ruta: backend/app/Modulos/Planes/Servicios/GeneradorPlanServicio.php

namespace App\Modulos\Planes\Servicios;

use App\Modulos\Materias\Servicios\MateriaServicio;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class GeneradorPlanServicio
{
    public function __construct(private MateriaServicio $materiaServicio) {}

    public function generar(Collection $materias, array $aprobadas, array $objetivas, int $limite): array
    {
        $this->materiaServicio->validarCatalogo($materias);
        if ($limite < 1 || $limite > 6) {
            throw ValidationException::withMessages(['limite' => 'Elige entre una y seis materias por etapa.']);
        }
        $catalogo = $materias->keyBy('codigo');
        $cumplidas = array_fill_keys($aprobadas, true);
        $pendientes = [];
        $agregar = function (string $codigo) use (&$agregar, &$pendientes, $catalogo, $cumplidas): void {
            if (! $catalogo->has($codigo)) {
                throw ValidationException::withMessages(['objetivo' => 'Faltan datos curriculares para este objetivo.']);
            }
            if (isset($cumplidas[$codigo]) || isset($pendientes[$codigo])) {
                return;
            }
            $pendientes[$codigo] = $catalogo[$codigo];
            foreach ($catalogo[$codigo]->prerrequisitos as $requisito) {
                $agregar($requisito->codigo);
            }
        };
        foreach (array_keys($objetivas) as $codigo) {
            $agregar($codigo);
        }
        $dependeDe = function (string $objetiva, string $candidata) use (&$dependeDe, $catalogo): bool {
            foreach ($catalogo[$objetiva]->prerrequisitos as $requisito) {
                if ($requisito->codigo === $candidata || $dependeDe($requisito->codigo, $candidata)) {
                    return true;
                }
            }

            return false;
        };
        $etapas = [];
        while ($pendientes !== []) {
            $habilitadas = array_values(array_filter($pendientes, fn ($materia): bool => $materia->prerrequisitos
                ->every(fn ($requisito): bool => isset($cumplidas[$requisito->codigo]))));
            if ($habilitadas === []) {
                throw ValidationException::withMessages(['mapa' => 'No es posible construir una ruta con los datos actuales.']);
            }
            $puntuar = function (string $codigo) use ($objetivas, $aprobadas, $dependeDe): int {
                return count(array_filter(array_keys($objetivas), fn (string $objetiva): bool => ! in_array($objetiva, $aprobadas, true) && $dependeDe($objetiva, $codigo)));
            };
            usort($habilitadas, fn ($a, $b): int => ($puntuar($b->codigo) <=> $puntuar($a->codigo))
                ?: ($a->semestre <=> $b->semestre) ?: strcmp($a->codigo, $b->codigo));
            $seleccion = array_slice($habilitadas, 0, $limite);
            $etapa = ['numero' => count($etapas) + 1, 'materias' => []];
            foreach ($seleccion as $materia) {
                $directa = array_key_exists($materia->codigo, $objetivas);
                $etapa['materias'][] = ['id' => $materia->id, 'codigo' => $materia->codigo, 'nombre' => $materia->nombre,
                    'prerrequisitos' => $materia->prerrequisitos->pluck('codigo')->all(),
                    'relacion' => $directa ? 'objetivo' : 'prerrequisito',
                    'explicacion' => $directa ? $objetivas[$materia->codigo] : 'Base necesaria para avanzar hacia las materias de tu objetivo.'];
            }
            $etapas[] = $etapa;
            foreach ($seleccion as $materia) {
                $cumplidas[$materia->codigo] = true;
                unset($pendientes[$materia->codigo]);
            }
        }

        return ['etapas' => $etapas, 'total_materias' => array_sum(array_map(fn ($etapa): int => count($etapa['materias']), $etapas)),
            'aprobadas' => array_values($aprobadas), 'objetivas_aprobadas' => array_values(array_intersect(array_keys($objetivas), $aprobadas)),
            'condiciones' => 'Ruta orientativa y ficticia. Cada etapa supone aprobar las anteriores; no verifica cupos, horarios ni oferta por periodo. Las demás obligaciones de titulación siguen vigentes.'];
    }
}
