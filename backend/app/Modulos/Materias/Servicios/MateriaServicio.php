<?php

// Ruta: backend/app/Modulos/Materias/Servicios/MateriaServicio.php

namespace App\Modulos\Materias\Servicios;

use App\Modulos\Materias\Modelos\Materia;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class MateriaServicio
{
    /**
     * Obtiene todas las materias con sus prerrequisitos.
     */
    public function obtenerTodas(?int $mapaId = null): Collection
    {
        return Materia::with('prerrequisitos')->when($mapaId, fn ($consulta) => $consulta->where('mapa_curricular_id', $mapaId))->orderBy('semestre')->orderBy('codigo')->get();
    }

    /**
     * Calcula el estado de cada materia dado un conjunto de IDs aprobados.
     * Estados: aprobada | habilitada | bloqueada
     */
    public function calcularEstados(Collection $materias, array $idsAprobados): array
    {
        $this->validarCatalogo($materias);
        $aprobados = array_flip($idsAprobados);
        $resultado = [];

        foreach ($materias as $materia) {
            $codigosReq = $materia->prerrequisitos->pluck('codigo')->toArray();

            if (isset($aprobados[$materia->codigo])) {
                $estado = 'aprobada';
                $requisitorPendientes = [];
            } elseif ($this->todosAprobados($codigosReq, $aprobados)) {
                $estado = 'habilitada';
                $requisitorPendientes = [];
            } else {
                $estado = 'bloqueada';
                $requisitorPendientes = array_values(array_filter($codigosReq, fn ($c) => ! isset($aprobados[$c])));
            }

            $resultado[] = [
                'id' => $materia->id,
                'codigo' => $materia->codigo,
                'nombre' => $materia->nombre,
                'semestre' => $materia->semestre,
                'estado' => $estado,
                'prerrequisitos' => $codigosReq,
                'requisitosPendientes' => $requisitorPendientes,
            ];
        }

        return $resultado;
    }

    public function validarCatalogo(Collection $materias): void
    {
        $porCodigo = $materias->keyBy('codigo');
        if ($porCodigo->count() !== $materias->count()) {
            throw ValidationException::withMessages(['mapa' => 'Hay claves duplicadas en el catálogo.']);
        }
        $estados = [];
        $visitar = function (string $codigo) use (&$visitar, &$estados, $porCodigo): void {
            if (($estados[$codigo] ?? 0) === 1) {
                throw ValidationException::withMessages(['mapa' => 'El mapa curricular contiene un ciclo.']);
            }
            if (($estados[$codigo] ?? 0) === 2) {
                return;
            }
            $estados[$codigo] = 1;
            $requisitos = $porCodigo[$codigo]->prerrequisitos->pluck('codigo')->all();
            if (count($requisitos) !== count(array_unique($requisitos))) {
                throw ValidationException::withMessages(['mapa' => 'Hay prerrequisitos duplicados.']);
            }
            foreach ($requisitos as $requisito) {
                if (! $porCodigo->has($requisito)) {
                    throw ValidationException::withMessages(['mapa' => 'Un prerrequisito no pertenece a este mapa.']);
                }
                $visitar($requisito);
            }
            $estados[$codigo] = 2;
        };
        foreach ($porCodigo->keys() as $codigo) {
            $visitar($codigo);
        }
    }

    private function todosAprobados(array $codigos, array $aprobados): bool
    {
        foreach ($codigos as $codigo) {
            if (! isset($aprobados[$codigo])) {
                return false;
            }
        }

        return true;
    }
}
