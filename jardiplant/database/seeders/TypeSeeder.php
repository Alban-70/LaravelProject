<?php

namespace Database\Seeders;

use App\Models\Type;
use Illuminate\Database\Seeder;

class TypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = ['Fleur', 'Arbre', 'Légume', 'Aromatique', 'Plante d’intérieur'];

        foreach ($types as $nom) {
            Type::firstOrCreate(['nom' => $nom]);
        }
    }
}
