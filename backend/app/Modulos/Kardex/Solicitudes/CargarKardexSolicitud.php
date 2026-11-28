<?php
// Ruta: backend/app/Modulos/Kardex/Solicitudes/CargarKardexSolicitud.php

namespace App\Modulos\Kardex\Solicitudes;

use Illuminate\Foundation\Http\FormRequest;

class CargarKardexSolicitud extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'archivo' => [
                'required',
                'file',
                'mimes:pdf',
                'max:5120', // 5 MB en kilobytes
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'archivo.required' => 'Selecciona un archivo PDF para cargar.',
            'archivo.file'     => 'El campo debe ser un archivo.',
            'archivo.mimes'    => 'Solo se aceptan archivos en formato PDF.',
            'archivo.max'      => 'El archivo no puede superar los 5 MB.',
        ];
    }
}
