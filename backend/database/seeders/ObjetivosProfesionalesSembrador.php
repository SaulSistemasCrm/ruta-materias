<?php

// Ruta: backend/database/seeders/ObjetivosProfesionalesSembrador.php

namespace Database\Seeders;

use App\Modulos\Materias\Modelos\Materia;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ObjetivosProfesionalesSembrador extends Seeder
{
    public function run(): void
    {
        $objetivos = [
            ['desarrollo-web', 'Desarrollo web', 'Construye aplicaciones conectadas, desde los datos hasta la experiencia del usuario.', [
                'BD' => 'Modelar y consultar los datos de una aplicación web.',
                'IS' => 'Diseñar software mantenible y trabajar con requisitos.',
                'PW' => 'Integrar tus conocimientos en un proyecto web.']],
            ['datos-ia', 'Datos e inteligencia artificial', 'Avanza de los fundamentos estadísticos a los sistemas inteligentes.', [
                'EST' => 'Interpretar datos y trabajar con incertidumbre.',
                'BD' => 'Organizar y consultar conjuntos de datos.',
                'IA' => 'Aplicar fundamentos de estructuras y estadística a sistemas inteligentes.']],
            ['desarrollo-software', 'Desarrollo de software', 'Fortalece algoritmos, diseño y construcción de proyectos completos.', [
                'ED' => 'Elegir estructuras adecuadas para resolver problemas.',
                'IS' => 'Organizar el diseño y mantenimiento de sistemas.',
                'PF' => 'Integrar conocimientos en un proyecto de software.']],
        ];
        foreach ($objetivos as [$clave, $nombre, $descripcion, $relaciones]) {
            DB::table('objetivos_profesionales')->updateOrInsert(['clave' => $clave], compact('nombre', 'descripcion'));
            $objetivoId = DB::table('objetivos_profesionales')->where('clave', $clave)->value('id');
            foreach ($relaciones as $codigo => $explicacion) {
                $materiaId = Materia::where('codigo', $codigo)->value('id');
                DB::table('materias_por_objetivo')->updateOrInsert(['objetivo_id' => $objetivoId, 'materia_id' => $materiaId], compact('explicacion'));
            }
        }
    }
}
