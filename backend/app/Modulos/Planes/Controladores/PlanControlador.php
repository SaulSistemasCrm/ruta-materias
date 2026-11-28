<?php

// Ruta: backend/app/Modulos/Planes/Controladores/PlanControlador.php

namespace App\Modulos\Planes\Controladores;

use App\Http\Controllers\Controller;
use App\Modulos\Historiales\Modelos\Historial;
use App\Modulos\Materias\Modelos\MapaCurricular;
use App\Modulos\Materias\Servicios\MateriaServicio;
use App\Modulos\Planes\Servicios\GeneradorPlanServicio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanControlador extends Controller
{
    public function ultimo(Request $solicitud): JsonResponse
    {
        $plan = DB::table('planes_academicos')->where('usuario_id', $solicitud->user()->id)->when($solicitud->query('historial_id'), fn ($consulta) => $consulta->where('historial_id', $solicitud->integer('historial_id')))->latest('id')->first();
        if (! $plan) {
            return response()->json(['datos' => null]);
        }
        $resultado = json_decode($plan->resultado, true, 512, JSON_THROW_ON_ERROR);
        $historial = Historial::with('materiasAprobadas')->findOrFail($plan->historial_id);
        $actuales = $historial->materiasAprobadas->pluck('codigo')->sort()->values()->all();
        $anteriores = collect($resultado['aprobadas'])->sort()->values()->all();
        if ($actuales !== $anteriores) {
            return response()->json(['datos' => null]);
        }

        return $this->mostrar($solicitud, $plan->id);
    }

    public function generar(Request $solicitud, GeneradorPlanServicio $generador, MateriaServicio $materias): JsonResponse
    {
        $datos = $solicitud->validate(['historial_id' => ['required', 'integer'],
            'objetivo_id' => ['required', 'integer', 'exists:objetivos_profesionales,id'],
            'limite' => ['required', 'integer', 'min:1', 'max:6']]);
        $historial = Historial::where('usuario_id', $solicitud->user()->id)->with('materiasAprobadas')->findOrFail($datos['historial_id']);
        $objetivo = DB::table('objetivos_profesionales')->find($datos['objetivo_id']);
        $objetivas = DB::table('materias_por_objetivo')->join('materias', 'materias.id', '=', 'materias_por_objetivo.materia_id')
            ->where('objetivo_id', $objetivo->id)->where('materias.mapa_curricular_id', $historial->mapa_curricular_id)
            ->pluck('materias_por_objetivo.explicacion', 'materias.codigo')->all();
        abort_if($objetivas === [], 422, 'Este objetivo no tiene materias configuradas para tu mapa.');

        $mapa = MapaCurricular::findOrFail($historial->mapa_curricular_id);
        $aprobadas = $historial->materiasAprobadas->pluck('codigo')->all();
        if (! $mapa->prerrequisitos_verificados) {
            $resultado = ['parcial' => true, 'etapas' => [], 'total_materias' => 0, 'aprobadas' => $aprobadas,
                'objetivas_aprobadas' => array_values(array_intersect(array_keys($objetivas), $aprobadas)),
                'pendientes_historial' => $materias->obtenerTodas($mapa->id)->reject(fn ($materia): bool => in_array($materia->codigo, $aprobadas, true))->map(fn ($materia): array => $materia->only(['codigo', 'nombre']))->values()->all(),
                'condiciones' => 'Orientación parcial basada en las materias registradas en tu kardex. Falta confirmar la versión del plan de estudios y sus prerrequisitos; aún no se pueden ordenar etapas ni determinar todas las materias necesarias para egresar.'];
        } else {
            $resultado = $generador->generar($materias->obtenerTodas($historial->mapa_curricular_id), $aprobadas, $objetivas, $datos['limite']);
        }
        $planId = DB::transaction(function () use ($solicitud, $datos, $resultado, $objetivo): int {
            $planId = DB::table('planes_academicos')->insertGetId(['usuario_id' => $solicitud->user()->id,
                'historial_id' => $datos['historial_id'], 'objetivo_id' => $objetivo->id, 'limite' => $datos['limite'],
                'resultado' => json_encode($resultado, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'creado_en' => now(), 'actualizado_en' => now()]);
            foreach ($resultado['etapas'] as $etapa) {
                $etapaId = DB::table('etapas_plan')->insertGetId(['plan_id' => $planId, 'numero' => $etapa['numero']]);
                foreach ($etapa['materias'] as $materia) {
                    DB::table('materias_por_etapa')->insert(['etapa_id' => $etapaId, 'materia_id' => $materia['id'],
                        'relacion' => $materia['relacion'], 'explicacion' => $materia['explicacion']]);
                }
            }

            return $planId;
        });

        return $this->mostrar($solicitud, $planId)->setStatusCode(201);
    }

    public function mostrar(Request $solicitud, int $id): JsonResponse
    {
        $plan = DB::table('planes_academicos')->where('usuario_id', $solicitud->user()->id)->find($id);
        abort_unless($plan, 404);
        $objetivo = DB::table('objetivos_profesionales')->find($plan->objetivo_id);

        return response()->json(['datos' => array_merge(json_decode($plan->resultado, true, 512, JSON_THROW_ON_ERROR),
            ['id' => $plan->id, 'historial_id' => $plan->historial_id, 'objetivo' => $objetivo, 'limite' => $plan->limite, 'creado_en' => $plan->creado_en])]);
    }
}
