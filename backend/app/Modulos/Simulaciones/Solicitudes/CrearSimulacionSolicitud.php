<?php
// Ruta: backend/app/Modulos/Simulaciones/Solicitudes/CrearSimulacionSolicitud.php

namespace App\Modulos\Simulaciones\Solicitudes;

use Illuminate\Foundation\Http\FormRequest;

class CrearSimulacionSolicitud extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'seleccionadas'   => ['required', 'array', 'min:1'],
            'seleccionadas.*' => ['required', 'string', 'max:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'seleccionadas.required'   => 'Debes seleccionar al menos una materia para simular.',
            'seleccionadas.array'      => 'El campo seleccionadas debe ser un arreglo.',
            'seleccionadas.min'        => 'Debes seleccionar al menos una materia.',
            'seleccionadas.*.required' => 'Cada código de materia es obligatorio.',
            'seleccionadas.*.string'   => 'Cada código de materia debe ser texto.',
        ];
    }
}
