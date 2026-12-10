<?php

use App\Models\Conseil;
use App\Models\Plante;
use App\Models\Type;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('visitors can see plants with their type and advice', function () {
    $this->withoutVite();

    $user = User::factory()->create([
        'name' => 'Alice Martin',
        'email' => 'alice@example.com',
    ]);
    $type = Type::factory()->create(['nom' => 'Fleur']);
    $plante = Plante::factory()->create([
        'nom' => 'Rose',
        'user_id' => $user->id,
        'type_id' => $type->id,
    ]);

    Conseil::factory()->create([
        'contenu' => 'Arrosez régulièrement.',
        'user_id' => $user->id,
        'plante_id' => $plante->id,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Catalogue')
            ->has('plantes', 1)
            ->where('plantes.0.nom', 'Rose')
            ->where('plantes.0.user.name', 'Alice Martin')
            ->missing('plantes.0.user.email')
            ->where('plantes.0.type.nom', 'Fleur')
            ->where('plantes.0.conseils.0.contenu', 'Arrosez régulièrement.')
        );
});

test('visitors see a message when the catalogue is empty', function () {
    $this->withoutVite();

    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Catalogue')
            ->has('plantes', 0)
        );
});
