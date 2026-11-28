<?php
// Ruta: backend/app/Modulos/Autenticacion/Solicitudes/RegistroSolicitud.php

namespace App\Modulos\Autenticacion\Solicitudes;

use Illuminate\Foundation\Http\FormRequest;

class RegistroSolicitud extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'    => ['required', 'string', 'min:2', 'max:100'],
            'correo'    => ['required', 'email', 'max:191', 'unique:usuarios,correo'],
            'contrasena' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required'      => 'El nombre es obligatorio.',
            'nombre.min'           => 'El nombre debe tener al menos 2 caracteres.',
            'nombre.max'           => 'El nombre no puede superar 100 caracteres.',
            'correo.required'      => 'El correo electrónico es obligatorio.',
            'correo.email'         => 'Ingresa un correo electrónico válido.',
            'correo.unique'        => 'Este correo ya está registrado.',
            'contrasena.required'  => 'La contraseña es obligatoria.',
            'contrasena.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'contrasena.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }
}
