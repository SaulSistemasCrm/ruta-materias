<?php

// Ruta: backend/app/Modulos/Historiales/Controladores/HistorialControlador.php

namespace App\Modulos\Historiales\Controladores;

use App\Http\Controllers\Controller;
use App\Modulos\Historiales\Modelos\Historial;
use App\Modulos\Historiales\Servicios\HistorialServicio;
use App\Modulos\Historiales\Solicitudes\GuardarHistorialSolicitud;
use App\Modulos\Kardex\Modelos\DocumentoKardex;
use App\Modulos\Materias\Modelos\MapaCurricular;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HistorialControlador extends Controller
{
    public function __construct(private HistorialServicio $historialServicio) {}

    public function actual(Request $solicitud): JsonResponse
    {
        $activo = Historial::where('usuario_id', $solicitud->user()->id)->find($solicitud->session()->get('historial_activo_id'));
        if ($activo) {
            return response()->json(['datos' => $this->historialServicio->formatear($activo->load('materiasAprobadas'))]);
        }
        $documento = DocumentoKardex::where('usuario_id', $solicitud->user()->id)->where('estado', 'confirmado')->latest('confirmado_en')->first();
        $mapa = $documento ? MapaCurricular::findOrFail($documento->mapa_curricular_id) : MapaCurricular::where('version', 'SIS-DEMO-01')->firstOrFail();
        $historial = Historial::firstOrCreate(['usuario_id' => $solicitud->user()->id, 'mapa_curricular_id' => $mapa->id],
            ['nombre' => 'Historial principal', 'descripcion' => 'Avance académico personal']);

        return response()->json(['datos' => $this->historialServicio->formatear($historial->load('materiasAprobadas'))]);
    }

    public function show(Request $solicitud, int $id): JsonResponse
    {
        $historial = Historial::where('usuario_id', $solicitud->user()->id)->with('materiasAprobadas')->findOrFail($id);

        return response()->json(['datos' => $this->historialServicio->formatear($historial)]);
    }

    public function update(GuardarHistorialSolicitud $solicitud, int $id): JsonResponse
    {
        $historial = Historial::where('usuario_id', $solicitud->user()->id)->with('materiasAprobadas')->findOrFail($id);
        $actualizado = $this->historialServicio->actualizarAprobadas($historial, $solicitud->validated()['aprobadas']);

        return response()->json(['mensaje' => 'Historial actualizado.', 'datos' => $this->historialServicio->formatear($actualizado)]);
    }
}
