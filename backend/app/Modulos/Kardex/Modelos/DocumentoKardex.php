<?php

// Ruta: backend/app/Modulos/Kardex/Modelos/DocumentoKardex.php

namespace App\Modulos\Kardex\Modelos;

use App\Modulos\Autenticacion\Modelos\Usuario;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentoKardex extends Model
{
    protected $table = 'documentos_kardex';

    const CREATED_AT = 'creado_en';

    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'usuario_id',
        'mapa_curricular_id',
        'resultado_confirmacion',
        'formato',
        'nombre_original',
        'ruta_almacenamiento',
        'tamano_bytes',
        'estado',
        'error_mensaje',
        'procesado_en',
        'confirmado_en',
    ];

    protected $casts = [
        'resultado_confirmacion' => 'array',
        'tamano_bytes' => 'integer',
        'procesado_en' => 'datetime',
        'confirmado_en' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function registros(): HasMany
    {
        return $this->hasMany(RegistroKardex::class, 'documento_id');
    }
}
