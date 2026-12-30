<?php

use App\Models\Conseil;
use App\Models\Plante;
use App\Models\Type;
use App\Models\User;

test('relancer les seeders garde les données existantes et ne crée pas de doublon', function () {
    $plante = Plante::factory()->create();

    $this->seed();
    $this->seed();

    $this->assertModelExists($plante);
    expect(Type::where('nom', 'Plante d’intérieur')->count())->toBe(1);
    expect(User::count())->toBe(3);
    expect(Plante::count())->toBe(11);
    expect(Conseil::count())->toBe(10);
});

test('on peut se connecter avec un compte de démonstration', function () {
    $this->seed();

    $this->post('/login', ['email' => 'camille@example.com', 'password' => 'password'])->assertRedirect('/jardin');
    $this->assertAuthenticated();
});
