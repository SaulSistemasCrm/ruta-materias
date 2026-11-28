<?php

// Ruta: backend/app/Modulos/Kardex/Controladores/KardexControlador.php

namespace App\Modulos\Kardex\Controladores;

use App\Http\Controllers\Controller;
use App\Modulos\Kardex\Modelos\DocumentoKardex;
use App\Modulos\Kardex\Servicios\CatalogoKardexServicio;
use App\Modulos\Kardex\Servicios\ConciliadorKardexServicio;
use App\Modulos\Kardex\Servicios\ConfirmadorKardexServicio;
use App\Modulos\Kardex\Servicios\LectorKardexServicio;
use App\Modulos\Kardex\Solicitudes\ActualizarRegistroSolicitud;
use App\Modulos\Kardex\Solicitudes\CargarKardexSolicitud;
use App\Modulos\Materias\Modelos\MapaCurricular;
use App\Modulos\Materias\Modelos\Materia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class KardexControlador extends Controller
{
    public function __construct(private LectorKardexServicio $lector, private ConciliadorKardexServicio $conciliador,
        private ConfirmadorKardexServicio $confirmador, private CatalogoKardexServicio $catalogo) {}

    public function listar(Request $solicitud): JsonResponse
    {
        return response()->json(['datos' => DocumentoKardex::where('usuario_id', $solicitud->user()->id)
            ->latest('id')->limit(20)->get()->map(fn ($documento) => $this->formatearDocumento($documento))]);
    }

    public function cargar(CargarKardexSolicitud $solicitud): JsonResponse
    {
        $archivo = $solicitud->file('archivo');
        try {
            $this->lector->validar($archivo);
        } catch (\InvalidArgumentException $error) {
            throw ValidationException::withMessages(['archivo' => $error->getMessage()]);
        }
        $ruta = $archivo->store('kardex/'.$solicitud->user()->id, 'private');
        abort_unless(is_string($ruta), 500, 'No se pudo almacenar el documento.');
        $documento = DocumentoKardex::create(['usuario_id' => $solicitud->user()->id,
            'mapa_curricular_id' => null, 'nombre_original' => $archivo->getClientOriginalName(),
            'ruta_almacenamiento' => $ruta, 'tamano_bytes' => $archivo->getSize(), 'estado' => 'procesando']);
        try {
            $texto = $this->lector->extraerTexto(Storage::disk('private')->path($ruta));
            $formato = $this->lector->detectarFormato($texto);
            $filasBrutas = $this->lector->parsearFilas($texto);
            $mapa = $this->catalogo->preparar($formato, $filasBrutas);
            $documento->update(['formato' => $formato, 'mapa_curricular_id' => $mapa->id]);
            $filas = $this->conciliador->conciliar($filasBrutas, $mapa->id);
        } catch (\RuntimeException $error) {
            $documento->update(['estado' => 'error', 'error_mensaje' => $error->getMessage()]);

            return response()->json(['mensaje' => $error->getMessage(), 'documento' => $this->formatearDocumento($documento)], 422);
        }
        DB::transaction(function () use ($documento, $filas): void {
            foreach ($filas as $fila) {
                $documento->registros()->create($fila);
            }
            $documento->update(['estado' => 'extraido', 'procesado_en' => now()]);
        });

        return response()->json($this->detalle($documento), 201);
    }

    public function mostrar(Request $solicitud, int $id): JsonResponse
    {
        return response()->json($this->detalle($this->propio($solicitud, $id)));
    }

    public function actualizarRegistros(ActualizarRegistroSolicitud $solicitud, int $id): JsonResponse
    {
        $documento = $this->propio($solicitud, $id);
        $mapa = MapaCurricular::findOrFail($documento->mapa_curricular_id);
        DB::transaction(function () use ($documento, $solicitud, $mapa): void {
            $documento = DocumentoKardex::whereKey($documento->id)->lockForUpdate()->firstOrFail();
            if ($documento->estado !== 'extraido') {
                throw ValidationException::withMessages(['documento' => 'Solo se pueden revisar documentos pendientes de confirmación.']);
            }
            foreach ($solicitud->validated()['registros'] as $datos) {
                $registro = $documento->registros()->whereKey($datos['id'])->first();
                if (! $registro) {
                    throw ValidationException::withMessages(['registros' => 'Una fila no pertenece a este documento.']);
                }
                $materia = isset($datos['materia_id']) ? Materia::where('mapa_curricular_id', $documento->mapa_curricular_id)->find($datos['materia_id']) : null;
                if (! $datos['excluida'] && ! $materia) {
                    throw ValidationException::withMessages(['registros' => 'Selecciona una materia del mapa o excluye la fila.']);
                }
                $nota = $datos['calificacion_corregida'] ?? $registro->calificacion_detectada;
                $acreditadaSinNota = $mapa->version === 'BUAP-LCC-KARDEX' && $nota === 'AC';
                if (! $datos['excluida'] && $datos['estado_importacion'] === 'aprobada'
                    && ! $acreditadaSinNota && (! is_numeric($nota) || $nota < $mapa->minima_aprobatoria || $nota > $mapa->escala_maxima)) {
                    throw ValidationException::withMessages(['registros' => 'La calificación no cumple la regla de aprobación del formato seleccionado.']);
                }
                $registro->update(['materia_id' => $materia?->id,
                    'estado_importacion' => $datos['estado_importacion'], 'excluida' => $datos['excluida'],
                    'estado_conciliacion' => $materia ? 'revisada' : 'sin_correspondencia',
                    'calificacion_corregida' => $datos['calificacion_corregida'] ?? null]);
            }
        });

        return response()->json($this->detalle($documento->fresh()));
    }

    public function confirmar(Request $solicitud, int $id): JsonResponse
    {
        $resultado = $this->confirmador->confirmar($this->propio($solicitud, $id));
        $solicitud->session()->put('historial_activo_id', $resultado['historial_id']);

        return response()->json(['mensaje' => 'Historial confirmado.', 'resultado' => $resultado]);
    }

    private function propio(Request $solicitud, int $id): DocumentoKardex
    {
        return DocumentoKardex::where('usuario_id', $solicitud->user()->id)->findOrFail($id);
    }

    private function detalle(DocumentoKardex $documento): array
    {
        $mapa = MapaCurricular::find($documento->mapa_curricular_id);

        return ['mapa' => $mapa, 'catalogo' => Materia::where('mapa_curricular_id', $documento->mapa_curricular_id)->orderBy('codigo')->get(['id', 'codigo', 'nombre']), 'documento' => $this->formatearDocumento($documento),
            'registros' => $documento->registros()->with('materia:id,codigo,nombre')->orderBy('id')->get()];
    }

    private function formatearDocumento(DocumentoKardex $documento): array
    {
        return $documento->only(['id', 'nombre_original', 'estado', 'error_mensaje', 'procesado_en', 'confirmado_en', 'creado_en', 'formato', 'mapa_curricular_id']);
    }
}
