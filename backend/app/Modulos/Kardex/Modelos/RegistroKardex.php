<?php

// Ruta: backend/app/Modulos/Kardex/Modelos/RegistroKardex.php

namespace App\Modulos\Kardex\Modelos;

use App\Modulos\Materias\Modelos\Materia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroKardex extends Model
{
    protected $table = 'registros_kardex';

    const CREATED_AT = 'creado_en';

    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'documento_id',
        'materia_id',
        'clave_detectada',
        'nombre_detectado',
        'calificacion_detectada',
        'estado_detectado',
        'periodo_detectado',
        'creditos_detectados',
        'estado_conciliacion',
        'estado_importacion',
        'excluida',
        'numero_fila',
        'texto_origen',
        'nrc_detectado',
        'recursamiento_detectado',
        'calificacion_corregida',
    ];

    protected $casts = [
        'excluida' => 'boolean',
        'numero_fila' => 'integer',
    ];

    public function documento(): BelongsTo
    {
        return $this->belongsTo(DocumentoKardex::class, 'documento_id');
    }

    public function materia(): BelongsTo
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }
}
