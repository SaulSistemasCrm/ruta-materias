<?php

// Ruta: backend/database/seeders/MapaCurricularSembrador.php

namespace Database\Seeders;

use App\Modulos\Historiales\Modelos\Historial;
use App\Modulos\Materias\Modelos\MapaCurricular;
use App\Modulos\Materias\Modelos\Materia;
use Illuminate\Database\Seeder;

class MapaCurricularSembrador extends Seeder
{
    /**
     * Siembra el mapa curricular ficticio con 12 materias en 4 semestres
     * y un historial de demostración.
     */
    public function run(): void
    {
        $mapa = MapaCurricular::firstOrCreate(['version' => 'SIS-DEMO-01'], ['nombre' => 'Ingeniería en Sistemas Computacionales (ficticio)', 'institucion' => 'Instituto Académico de Demostración', 'activo' => true, 'es_demostracion' => true, 'prerrequisitos_verificados' => true]);
        // --- Materias ---
        $datos = [
            ['codigo' => 'P1',  'nombre' => 'Programación I',           'semestre' => 1],
            ['codigo' => 'M1',  'nombre' => 'Matemáticas I',            'semestre' => 1],
            ['codigo' => 'COM', 'nombre' => 'Comunicación',             'semestre' => 1],
            ['codigo' => 'P2',  'nombre' => 'Programación II',          'semestre' => 2],
            ['codigo' => 'MD',  'nombre' => 'Matemáticas Discretas',    'semestre' => 2],
            ['codigo' => 'EST', 'nombre' => 'Estadística',              'semestre' => 2],
            ['codigo' => 'ED',  'nombre' => 'Estructuras de Datos',     'semestre' => 3],
            ['codigo' => 'BD',  'nombre' => 'Bases de Datos',           'semestre' => 3],
            ['codigo' => 'IS',  'nombre' => 'Ingeniería de Software',   'semestre' => 3],
            ['codigo' => 'IA',  'nombre' => 'Inteligencia Artificial',  'semestre' => 4],
            ['codigo' => 'PW',  'nombre' => 'Proyecto Web',             'semestre' => 4],
            ['codigo' => 'PF',  'nombre' => 'Proyecto Final',           'semestre' => 4],
        ];

        foreach ($datos as $dato) {
            Materia::updateOrCreate(['codigo' => $dato['codigo']], array_merge($dato, ['mapa_curricular_id' => $mapa->id, 'creditos' => 6]));
        }

        // --- Prerrequisitos ---
        $m = fn (string $c) => Materia::where('codigo', $c)->firstOrFail();

        $relaciones = [
            'P2' => ['P1'],
            'MD' => ['M1'],
            'EST' => ['M1'],
            'ED' => ['P2', 'MD'],
            'BD' => ['P2'],
            'IS' => ['P2', 'COM'],
            'IA' => ['ED', 'EST'],
            'PW' => ['BD', 'IS'],
            'PF' => ['ED', 'BD', 'IS'],
        ];

        foreach ($relaciones as $codigo => $prereqs) {
            $materia = $m($codigo);
            $ids = collect($prereqs)->map(fn ($c) => $m($c)->id)->toArray();
            $materia->prerrequisitos()->sync($ids);
        }

        $this->command?->info('Mapa curricular ficticio preparado.');
    }
}
