<?php

// Ruta: backend/app/Modulos/Autenticacion/Controladores/AutenticacionControlador.php

namespace App\Modulos\Autenticacion\Controladores;

use App\Http\Controllers\Controller;
use App\Modulos\Autenticacion\Modelos\Usuario;
use App\Modulos\Autenticacion\Solicitudes\InicioSesionSolicitud;
use App\Modulos\Autenticacion\Solicitudes\RegistroSolicitud;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AutenticacionControlador extends Controller
{
    /**
     * POST /api/registro
     * Crea un nuevo usuario y lo autentica.
     */
    public function registro(RegistroSolicitud $solicitud): JsonResponse
    {
        $usuario = Usuario::create([
            'nombre' => $solicitud->nombre,
            'correo' => $solicitud->correo,
            'contrasena' => $solicitud->contrasena,
        ]);

        Auth::guard('web')->login($usuario);
        $solicitud->session()->regenerate();

        return response()->json([
            'mensaje' => 'Cuenta creada correctamente.',
            'usuario' => $this->formatearUsuario($usuario),
        ], 201);
    }

    /**
     * POST /api/iniciar-sesion
     * Autentica al usuario con correo y contraseña.
     */
    public function iniciarSesion(InicioSesionSolicitud $solicitud): JsonResponse
    {
        $clave = $this->claveRateLimit($solicitud);

        if (RateLimiter::tooManyAttempts($clave, 5)) {
            $segundos = RateLimiter::availableIn($clave);
            throw ValidationException::withMessages([
                'correo' => "Demasiados intentos. Espera {$segundos} segundos.",
            ]);
        }

        if (! Auth::guard('web')->attempt(['correo' => $solicitud->correo, 'password' => $solicitud->contrasena])) {
            RateLimiter::hit($clave, 60);
            throw ValidationException::withMessages([
                'correo' => 'Las credenciales no son correctas.',
            ]);
        }

        RateLimiter::clear($clave);
        $solicitud->session()->regenerate();

        return response()->json([
            'mensaje' => 'Sesión iniciada correctamente.',
            'usuario' => $this->formatearUsuario(Auth::guard('web')->user()),
        ]);
    }

    /**
     * GET /api/usuario
     * Devuelve los datos del usuario autenticado.
     */
    public function usuario(Request $solicitud): JsonResponse
    {
        return response()->json([
            'usuario' => $this->formatearUsuario($solicitud->user()),
        ]);
    }

    /**
     * POST /api/cerrar-sesion
     * Cierra la sesión del usuario.
     */
    public function cerrarSesion(Request $solicitud): JsonResponse
    {
        Auth::guard('web')->logout();
        $solicitud->session()->invalidate();
        $solicitud->session()->regenerateToken();

        return response()->json([
            'mensaje' => 'Sesión cerrada correctamente.',
        ]);
    }

    private function formatearUsuario(mixed $usuario): array
    {
        return [
            'id' => $usuario->id,
            'nombre' => $usuario->nombre,
            'correo' => $usuario->correo,
        ];
    }

    private function claveRateLimit(Request $solicitud): string
    {
        return Str::transliterate(Str::lower($solicitud->input('correo')).'|'.$solicitud->ip());
    }
}
