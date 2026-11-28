<?php

// Ruta: backend/database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Siembra la base de datos con el mapa curricular ficticio.
     */
    public function run(): void
    {
        $this->call([MapaCurricularSembrador::class, ObjetivosProfesionalesSembrador::class]);
    }
}
