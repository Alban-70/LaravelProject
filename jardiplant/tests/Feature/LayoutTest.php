<?php

use App\Models\User;

test('le menu propose la connexion et l’inscription aux visiteurs', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('Inscription')
        ->assertDontSee('Mon jardin')
        ->assertDontSee('Déconnexion');
});

test('le menu propose le jardin et la déconnexion aux utilisateurs connectés', function () {
    $user = User::factory()->create(['name' => 'Alice Martin']);

    $this->actingAs($user)
        ->get('/settings/profile')
        ->assertOk()
        ->assertSee(['Mon jardin', 'Alice Martin', 'Déconnexion'])
        ->assertDontSee('Inscription');
});

test('les erreurs de connexion sont affichées en français', function () {
    User::factory()->create(['email' => 'alice@example.com']);

    $this->followingRedirects()
        ->from('/login')
        ->post('/login', ['email' => 'alice@example.com', 'password' => 'mauvais'])
        ->assertSee('Adresse e-mail ou mot de passe incorrect.');
});
