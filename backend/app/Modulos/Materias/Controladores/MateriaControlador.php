<?php

// Ruta: backend/app/Modulos/Materias/Controladores/MateriaControlador.php

namespace App\Modulos\Materias\Controladores;

use App\Http\Controllers\Controller;
use App\Modulos\Materias\Modelos\MapaCurricular;
use App\Modulos\Materias\Servicios\MateriaServicio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MateriaControlador extends Controller
{
    public function __construct(private MateriaServicio $materiaServicio) {}

    /**
     * GET /api/materias
     * Devuelve todas las materias con sus prerrequisitos.
     */
    public function index(Request $solicitud): JsonResponse
    {
        $materias = $this->materiaServicio->obtenerTodas((int) ($solicitud->query('mapa_curricular_id') ?: MapaCurricular::where('version', 'SIS-DEMO-01')->value('id')));

        $datos = $materias->map(fn ($m) => [
            'id' => $m->id,
            'codigo' => $m->codigo,
            'nombre' => $m->nombre,
            'semestre' => $m->semestre,
            'prerrequisitos' => $m->prerrequisitos->pluck('codigo')->toArray(),
        ]);

        return response()->json([
            'datos' => $datos,
        ]);
    }
}
