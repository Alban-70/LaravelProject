<?php

namespace Database\Factories;

use App\Models\Plante;
use App\Models\Type;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plante>
 */
class PlanteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom' => fake()->word(),
            'description' => fake()->sentence(),
            'exposition' => fake()->randomElement(['Soleil', 'Mi-ombre', 'Ombre']),
            'frequence_arrosage' => fake()->randomElement(['Quotidien', 'Hebdomadaire', 'Mensuel']),
            'user_id' => User::factory(),
            'type_id' => Type::factory(),
        ];
    }
}
