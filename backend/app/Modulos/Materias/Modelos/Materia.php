<?php

// Ruta: backend/app/Modulos/Materias/Modelos/Materia.php

namespace App\Modulos\Materias\Modelos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Materia extends Model
{
    protected $table = 'materias';

    const CREATED_AT = 'creado_en';

    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'mapa_curricular_id',
        'codigo',
        'nombre',
        'semestre',
        'creditos',
    ];

    protected $casts = [
        'semestre' => 'integer',
    ];

    /**
     * Materias que son prerrequisito de esta materia.
     */
    public function prerrequisitos(): BelongsToMany
    {
        return $this->belongsToMany(
            Materia::class,
            'prerrequisitos',
            'materia_id',
            'prerrequisito_id'
        );
    }

    /**
     * Materias que dependen de esta materia como prerrequisito.
     */
    public function dependientes(): BelongsToMany
    {
        return $this->belongsToMany(
            Materia::class,
            'prerrequisitos',
            'prerrequisito_id',
            'materia_id'
        );
    }
}
