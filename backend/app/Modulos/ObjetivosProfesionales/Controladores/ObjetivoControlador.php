<?php

// Ruta: backend/app/Modulos/ObjetivosProfesionales/Controladores/ObjetivoControlador.php

namespace App\Modulos\ObjetivosProfesionales\Controladores;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ObjetivoControlador extends Controller
{
    public function listar(): JsonResponse
    {
        return response()->json(['datos' => DB::table('objetivos_profesionales')->orderBy('id')->get()]);
    }
}
