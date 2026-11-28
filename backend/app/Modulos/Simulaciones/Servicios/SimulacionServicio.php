<?php
// Ruta: backend/app/Modulos/Simulaciones/Servicios/SimulacionServicio.php

namespace App\Modulos\Simulaciones\Servicios;

use App\Modulos\Materias\Modelos\Materia;
use App\Modulos\Materias\Servicios\MateriaServicio;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class SimulacionServicio
{
    public function __construct(private MateriaServicio $materiaServicio) {}

    /**
     * Ejecuta la simulación dado un historial real y una selección de materias.
     *
     * @param  Collection  $materias        Todas las materias con prerrequisitos cargados.
     * @param  array       $idsAprobados    Códigos aprobados en el historial real.
     * @param  array       $seleccionados   Códigos seleccionados para simular.
     * @return array
     */
    public function simular(Collection $materias, array $idsAprobados, array $seleccionados): array
    {
        $this->validarSeleccion($materias, $idsAprobados, $seleccionados);

        // Estados antes de simular
        $estadosAntes = $this->materiaServicio->calcularEstados($materias, $idsAprobados);
        $habilitadasAntes = collect($estadosAntes)
            ->where('estado', 'habilitada')
            ->pluck('codigo')
            ->flip()
            ->toArray();

        // Conjunto simulado: historial real + seleccionados
        $aprobadosSimulados = array_merge($idsAprobados, $seleccionados);

        // Estados después de simular
        $estadosDespues = $this->materiaServicio->calcularEstados($materias, $aprobadosSimulados);

        // Nuevas habilitadas: habilitadas después que no lo estaban antes
        $nuevasHabilitadas = collect($estadosDespues)
            ->filter(fn($m) => $m['estado'] === 'habilitada' && !isset($habilitadasAntes[$m['codigo']]))
            ->values()
            ->toArray();

        // Explicaciones
        $explicaciones = $this->generarExplicaciones($nuevasHabilitadas, $aprobadosSimulados);

        return [
            'seleccionadas'      => $seleccionados,
            'nuevasHabilitadas'  => $nuevasHabilitadas,
            'totalNuevas'        => count($nuevasHabilitadas),
            'explicaciones'      => $explicaciones,
            'estadosDespues'     => $estadosDespues,
        ];
    }

    /**
     * Valida la selección de materias.
     */
    private function validarSeleccion(Collection $materias, array $idsAprobados, array $seleccionados): void
    {
        // Detectar duplicados
        if (count($seleccionados) !== count(array_unique($seleccionados))) {
            throw ValidationException::withMessages([
                'seleccionadas' => 'La lista contiene identificadores de materia repetidos.',
            ]);
        }

        $codigosValidos = $materias->pluck('codigo')->flip()->toArray();
        $aprobados = array_flip($idsAprobados);

        // Calcular materias habilitadas en el historial real
        $estadosReales = $this->materiaServicio->calcularEstados($materias, $idsAprobados);
        $habilitadas = collect($estadosReales)->where('estado', 'habilitada')->pluck('codigo')->flip()->toArray();

        foreach ($seleccionados as $codigo) {
            // Verificar existencia
            if (!isset($codigosValidos[$codigo])) {
                throw ValidationException::withMessages([
                    'seleccionadas' => "La materia '{$codigo}' no existe en el mapa curricular.",
                ]);
            }
            // Verificar que sea habilitada (no aprobada, no bloqueada)
            if (!isset($habilitadas[$codigo])) {
                throw ValidationException::withMessages([
                    'seleccionadas' => "La materia '{$codigo}' no está habilitada en el historial actual.",
                ]);
            }
        }
    }

    private function generarExplicaciones(array $nuevasHabilitadas, array $aprobadosSimulados): array
    {
        $aprobados = array_flip($aprobadosSimulados);
        $explicaciones = [];

        foreach ($nuevasHabilitadas as $materia) {
            $prereqs = implode(', ', $materia['prerrequisitos']);
            $explicaciones[] = [
                'codigo'   => $materia['codigo'],
                'nombre'   => $materia['nombre'],
                'mensaje'  => empty($materia['prerrequisitos'])
                    ? "'{$materia['nombre']}' se habilitó porque no tiene prerrequisitos."
                    : "'{$materia['nombre']}' se habilitó porque todos sus prerrequisitos ({$prereqs}) están aprobados en la simulación.",
            ];
        }

        return $explicaciones;
    }
}
