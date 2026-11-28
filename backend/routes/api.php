<?php

// Ruta: backend/routes/api.php

use App\Modulos\Autenticacion\Controladores\AutenticacionControlador;
use App\Modulos\Historiales\Controladores\HistorialControlador;
use App\Modulos\Kardex\Controladores\KardexControlador;
use App\Modulos\Materias\Controladores\MateriaControlador;
use App\Modulos\ObjetivosProfesionales\Controladores\ObjetivoControlador;
use App\Modulos\Planes\Controladores\PlanControlador;
use App\Modulos\Simulaciones\Controladores\SimulacionControlador;
use Illuminate\Support\Facades\Route;

Route::post('/registro', [AutenticacionControlador::class, 'registro']);
Route::post('/iniciar-sesion', [AutenticacionControlador::class, 'iniciarSesion']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/usuario', [AutenticacionControlador::class, 'usuario']);
    Route::post('/cerrar-sesion', [AutenticacionControlador::class, 'cerrarSesion']);
    Route::get('/historial', [HistorialControlador::class, 'actual']);
    Route::get('/historiales/{historial}', [HistorialControlador::class, 'show']);
    Route::put('/historiales/{historial}', [HistorialControlador::class, 'update']);
    Route::post('/historiales/{historial}/simulaciones', [SimulacionControlador::class, 'store']);
    Route::post('/kardex', [KardexControlador::class, 'cargar']);
    Route::get('/kardex', [KardexControlador::class, 'listar']);
    Route::get('/kardex/{documento}', [KardexControlador::class, 'mostrar']);
    Route::put('/kardex/{documento}/registros', [KardexControlador::class, 'actualizarRegistros']);
    Route::post('/kardex/{documento}/confirmar', [KardexControlador::class, 'confirmar']);
    Route::get('/objetivos-profesionales', [ObjetivoControlador::class, 'listar']);
    Route::post('/planes', [PlanControlador::class, 'generar']);
    Route::get('/planes', [PlanControlador::class, 'ultimo']);
    Route::get('/planes/{plan}', [PlanControlador::class, 'mostrar']);
});

Route::get('/materias', [MateriaControlador::class, 'index']);
