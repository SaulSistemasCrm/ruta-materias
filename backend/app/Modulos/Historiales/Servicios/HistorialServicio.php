<?php

// Ruta: backend/app/Modulos/Historiales/Servicios/HistorialServicio.php

namespace App\Modulos\Historiales\Servicios;

use App\Modulos\Historiales\Modelos\Historial;
use App\Modulos\Materias\Modelos\MapaCurricular;
use App\Modulos\Materias\Modelos\Materia;
use App\Modulos\Materias\Servicios\MateriaServicio;
use Illuminate\Validation\ValidationException;

class HistorialServicio
{
    /**
     * Obtiene el historial con sus materias aprobadas.
     */
    public function obtenerConAprobadas(int $id): Historial
    {
        return Historial::with('materiasAprobadas')->findOrFail($id);
    }

    /**
     * Actualiza el conjunto de materias aprobadas del historial.
     * Valida que todos los códigos existan.
     *
     * @param  array  $codigos  Array de códigos de materias aprobadas.
     */
    public function actualizarAprobadas(Historial $historial, array $codigos): Historial
    {
        // Eliminar duplicados
        $codigos = array_unique($codigos);

        // Validar existencia
        $materiasEncontradas = Materia::where('mapa_curricular_id', $historial->mapa_curricular_id)->whereIn('codigo', $codigos)->get();
        if ($materiasEncontradas->count() !== count($codigos)) {
            $encontrados = $materiasEncontradas->pluck('codigo')->toArray();
            $noEncontrados = array_diff($codigos, $encontrados);
            throw ValidationException::withMessages([
                'aprobadas' => 'Las siguientes materias no existen: '.implode(', ', $noEncontrados),
            ]);
        }

        $ids = $materiasEncontradas->pluck('id')->toArray();
        $pivotData = array_fill_keys($ids, ['aprobado_en' => now()]);

        // Preservar fecha original si ya existía
        $yaAprobadas = $historial->materiasAprobadas()->whereIn('materia_id', $ids)->get();
        foreach ($yaAprobadas as $materia) {
            $pivotData[$materia->id] = ['aprobado_en' => $materia->pivot->aprobado_en];
        }

        $historial->materiasAprobadas()->sync($pivotData);

        return $historial->load('materiasAprobadas');
    }

    /**
     * Formatea el historial para la respuesta de la API.
     */
    public function formatear(Historial $historial): array
    {
        $mapa = MapaCurricular::find($historial->mapa_curricular_id);
        $materias = app(MateriaServicio::class)->obtenerTodas($historial->mapa_curricular_id);
        $aprobadas = $historial->materiasAprobadas->pluck('codigo')->all();
        $estados = $mapa && ! $mapa->prerrequisitos_verificados
            ? $materias->map(fn ($materia): array => ['id' => $materia->id, 'codigo' => $materia->codigo, 'nombre' => $materia->nombre,
                'semestre' => $materia->semestre, 'prerrequisitos' => [], 'requisitosPendientes' => [],
                'estado' => in_array($materia->codigo, $aprobadas, true) ? 'aprobada' : 'por_verificar'])->all()
            : app(MateriaServicio::class)->calcularEstados($materias, $aprobadas);

        return ['mapa' => $mapa, 'creditos_aprobados' => (float) $historial->materiasAprobadas->sum('creditos'),
            'id' => $historial->id,
            'nombre' => $historial->nombre,
            'descripcion' => $historial->descripcion,
            'aprobadas' => $historial->materiasAprobadas->pluck('codigo')->toArray(),
            'estados' => $estados,
            'creado_en' => $historial->creado_en,
            'actualizado_en' => $historial->actualizado_en,
        ];
    }
}
