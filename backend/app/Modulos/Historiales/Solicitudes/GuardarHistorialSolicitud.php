<?php

// Ruta: backend/app/Modulos/Historiales/Solicitudes/GuardarHistorialSolicitud.php

namespace App\Modulos\Historiales\Solicitudes;

use Illuminate\Foundation\Http\FormRequest;

class GuardarHistorialSolicitud extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'aprobadas' => ['present', 'array'],
            'aprobadas.*' => ['required', 'string', 'max:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'aprobadas.required' => 'El campo aprobadas es obligatorio.',
            'aprobadas.array' => 'El campo aprobadas debe ser un arreglo.',
            'aprobadas.*.required' => 'Cada código de materia es obligatorio.',
            'aprobadas.*.string' => 'Cada código de materia debe ser texto.',
        ];
    }
}
