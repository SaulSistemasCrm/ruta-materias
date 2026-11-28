<?php

// Ruta: backend/app/Modulos/Simulaciones/Controladores/SimulacionControlador.php

namespace App\Modulos\Simulaciones\Controladores;

use App\Http\Controllers\Controller;
use App\Modulos\Historiales\Modelos\Historial;
use App\Modulos\Historiales\Servicios\HistorialServicio;
use App\Modulos\Materias\Modelos\MapaCurricular;
use App\Modulos\Materias\Servicios\MateriaServicio;
use App\Modulos\Simulaciones\Servicios\SimulacionServicio;
use App\Modulos\Simulaciones\Solicitudes\CrearSimulacionSolicitud;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class SimulacionControlador extends Controller
{
    public function __construct(
        private SimulacionServicio $simulacionServicio,
        private HistorialServicio $historialServicio,
        private MateriaServicio $materiaServicio,
    ) {}

    /**
     * POST /api/historiales/{historial}/simulaciones
     * Simula la aprobación de materias seleccionadas y calcula nuevas habilitadas.
     */
    public function store(CrearSimulacionSolicitud $solicitud, int $id): JsonResponse
    {
        $historial = Historial::where('usuario_id', $solicitud->user()->id)->with('materiasAprobadas')->findOrFail($id);
        $mapa = MapaCurricular::find($historial->mapa_curricular_id);
        if (! $mapa?->prerrequisitos_verificados) {
            throw ValidationException::withMessages(['mapa' => 'Necesitamos verificar los prerrequisitos del mapa curricular antes de simular.']);
        }
        $aprobados = $historial->materiasAprobadas->pluck('codigo')->toArray();

        $materias = $this->materiaServicio->obtenerTodas($historial->mapa_curricular_id);

        try {
            $resultado = $this->simulacionServicio->simular(
                $materias,
                $aprobados,
                $solicitud->validated()['seleccionadas']
            );
        } catch (ValidationException $e) {
            return response()->json([
                'mensaje' => 'Selección inválida.',
                'errores' => $e->errors(),
            ], 422);
        }

        return response()->json([
            'datos' => $resultado,
        ]);
    }
}
