<?php

// Ruta: backend/database/factories/UsuarioFabricaFactory.php

namespace Database\Factories;

use App\Modulos\Autenticacion\Modelos\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class UsuarioFabricaFactory extends Factory
{
    protected $model = Usuario::class;

    public function definition(): array
    {
        return ['nombre' => fake()->name(), 'correo' => fake()->unique()->safeEmail(), 'contrasena' => 'PruebaSegura2026!'];
    }
}
