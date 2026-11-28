<?php

// Ruta: backend/app/Modulos/Historiales/Modelos/Historial.php

namespace App\Modulos\Historiales\Modelos;

use App\Modulos\Autenticacion\Modelos\Usuario;
use App\Modulos\Materias\Modelos\Materia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Historial extends Model
{
    protected $table = 'historiales';

    const CREATED_AT = 'creado_en';

    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'usuario_id',
        'mapa_curricular_id',
        'nombre',
        'descripcion',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * Materias aprobadas en este historial.
     */
    public function materiasAprobadas(): BelongsToMany
    {
        return $this->belongsToMany(
            Materia::class,
            'materias_aprobadas',
            'historial_id',
            'materia_id'
        )->withPivot('aprobado_en')->withTimestamps('aprobado_en', 'aprobado_en');
    }
}
