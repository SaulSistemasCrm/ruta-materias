<?php
// Ruta: backend/app/Modulos/Autenticacion/Solicitudes/InicioSesionSolicitud.php

namespace App\Modulos\Autenticacion\Solicitudes;

use Illuminate\Foundation\Http\FormRequest;

class InicioSesionSolicitud extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'correo'    => ['required', 'email'],
            'contrasena' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'correo.required'     => 'El correo electrónico es obligatorio.',
            'correo.email'        => 'Ingresa un correo electrónico válido.',
            'contrasena.required' => 'La contraseña es obligatoria.',
        ];
    }
}
