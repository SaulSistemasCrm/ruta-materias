<?php

// Ruta: backend/app/Modulos/Kardex/Solicitudes/ActualizarRegistroSolicitud.php

namespace App\Modulos\Kardex\Solicitudes;

use Illuminate\Foundation\Http\FormRequest;

class ActualizarRegistroSolicitud extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'registros' => ['required', 'array', 'min:1', 'max:300'],
            'registros.*.id' => ['required', 'integer', 'distinct'],
            'registros.*.estado_importacion' => ['required', 'in:aprobada,no_acreditada,pendiente'],
            'registros.*.excluida' => ['required', 'boolean'],
            'registros.*.materia_id' => ['nullable', 'integer', 'exists:materias,id'],
            'registros.*.calificacion_corregida' => ['nullable', 'string', 'max:20'],
        ];
    }
}
