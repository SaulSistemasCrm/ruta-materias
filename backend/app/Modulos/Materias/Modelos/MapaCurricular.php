<?php

// Ruta: backend/app/Modulos/Materias/Modelos/MapaCurricular.php

namespace App\Modulos\Materias\Modelos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MapaCurricular extends Model
{
    protected $table = 'mapas_curriculares';

    const CREATED_AT = 'creado_en';

    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'nombre',
        'institucion',
        'version',
        'activo',
        'es_demostracion',
        'prerrequisitos_verificados',
        'escala_maxima',
        'minima_aprobatoria',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'es_demostracion' => 'boolean',
        'prerrequisitos_verificados' => 'boolean',
        'escala_maxima' => 'float',
        'minima_aprobatoria' => 'float',
    ];

    public function materias(): HasMany
    {
        return $this->hasMany(Materia::class, 'mapa_curricular_id');
    }
}
