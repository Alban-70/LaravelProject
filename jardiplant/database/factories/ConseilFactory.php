<?php

namespace Database\Factories;

use App\Models\Conseil;
use App\Models\Plante;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conseil>
 */
class ConseilFactory extends Factory
{
    public function definition(): array
    {
        return [
            'contenu' => fake()->sentence(),
            'user_id' => User::factory(),
            'plante_id' => Plante::factory(),
        ];
    }
}
