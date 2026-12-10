<?php

use App\Models\Type;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to login when visiting their garden', function () {
    $this->get(route('jardin.index'))
        ->assertRedirect(route('login'));
});

test('a user only sees their own plants', function () {
    $this->withoutVite();

    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $type = Type::factory()->create(['nom' => 'Fleur']);

    $user->plantes()->create([
        'nom' => 'Ma rose',
        'description' => 'Une rose rouge.',
        'exposition' => 'Soleil',
        'frequence_arrosage' => 'Hebdomadaire',
        'type_id' => $type->id,
    ]);

    $otherUser->plantes()->create([
        'nom' => 'Sa tulipe',
        'description' => 'Une tulipe jaune.',
        'exposition' => 'Mi-ombre',
        'frequence_arrosage' => 'Hebdomadaire',
        'type_id' => $type->id,
    ]);

    $this->actingAs($user)
        ->get(route('jardin.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Jardin/Index')
            ->has('plantes', 1)
            ->where('plantes.0.nom', 'Ma rose')
            ->has('types', 1)
            ->where('types.0.nom', 'Fleur')
        );
});

test('a user can add a plant to their own garden', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $type = Type::factory()->create();

    $this->actingAs($user)
        ->post(route('jardin.store'), [
            'nom' => 'Ma plante',
            'description' => 'Une plante de test.',
            'exposition' => 'Soleil',
            'frequence_arrosage' => 'Hebdomadaire',
            'type_id' => $type->id,
            'user_id' => $otherUser->id,
        ])
        ->assertRedirect(route('jardin.index'));

    $this->assertDatabaseHas('plantes', [
        'nom' => 'Ma plante',
        'user_id' => $user->id,
        'type_id' => $type->id,
    ]);

    $this->assertDatabaseMissing('plantes', [
        'nom' => 'Ma plante',
        'user_id' => $otherUser->id,
    ]);
});

test('plant fields are required', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('jardin.store'), [])
        ->assertSessionHasErrors([
            'nom' => 'Le nom de la plante est obligatoire.',
            'description' => 'La description est obligatoire.',
            'exposition' => 'L’exposition est obligatoire.',
            'frequence_arrosage' => 'La fréquence d’arrosage est obligatoire.',
            'type_id' => 'Le type de plante est obligatoire.',
        ]);

    $this->assertDatabaseCount('plantes', 0);
});

test('a plant must use an existing type', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('jardin.store'), [
            'nom' => 'Ma plante',
            'description' => 'Une plante de test.',
            'exposition' => 'Soleil',
            'frequence_arrosage' => 'Hebdomadaire',
            'type_id' => 999,
        ])
        ->assertSessionHasErrors([
            'type_id' => 'Le type sélectionné n’existe pas.',
        ]);

    $this->assertDatabaseCount('plantes', 0);
});

test('a user can open the edit form for their own plant', function () {
    $this->withoutVite();

    $user = User::factory()->create();
    $type = Type::factory()->create();
    $plante = $user->plantes()->create([
        'nom' => 'Ma plante',
        'description' => 'Une plante de test.',
        'exposition' => 'Soleil',
        'frequence_arrosage' => 'Hebdomadaire',
        'type_id' => $type->id,
    ]);

    $this->actingAs($user)
        ->get(route('jardin.edit', $plante->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Jardin/Edit')
            ->where('plante.nom', 'Ma plante')
            ->where('plante.type_id', $type->id)
        );
});

test('a user cannot open another user’s plant edit form', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $type = Type::factory()->create();
    $plante = $owner->plantes()->create([
        'nom' => 'Plante privée',
        'description' => 'Une plante de test.',
        'exposition' => 'Soleil',
        'frequence_arrosage' => 'Hebdomadaire',
        'type_id' => $type->id,
    ]);

    $this->actingAs($otherUser)
        ->get(route('jardin.edit', $plante->id))
        ->assertNotFound();
});

test('a user can update a plant in their own garden', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $type = Type::factory()->create();
    $plante = $user->plantes()->create([
        'nom' => 'Ancien nom',
        'description' => 'Ancienne description.',
        'exposition' => 'Ombre',
        'frequence_arrosage' => 'Mensuel',
        'type_id' => $type->id,
    ]);

    $this->actingAs($user)
        ->put(route('jardin.update', $plante->id), [
            'nom' => 'Nouveau nom',
            'description' => 'Nouvelle description.',
            'exposition' => 'Soleil',
            'frequence_arrosage' => 'Hebdomadaire',
            'type_id' => $type->id,
            'user_id' => $otherUser->id,
        ])
        ->assertRedirect(route('jardin.index'));

    $this->assertDatabaseHas('plantes', [
        'id' => $plante->id,
        'nom' => 'Nouveau nom',
        'user_id' => $user->id,
    ]);
});

test('a user cannot update another user’s plant', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $type = Type::factory()->create();
    $plante = $owner->plantes()->create([
        'nom' => 'Plante privée',
        'description' => 'Une plante de test.',
        'exposition' => 'Soleil',
        'frequence_arrosage' => 'Hebdomadaire',
        'type_id' => $type->id,
    ]);

    $this->actingAs($otherUser)
        ->put(route('jardin.update', $plante->id), [
            'nom' => 'Nom modifié',
            'description' => 'Description modifiée.',
            'exposition' => 'Ombre',
            'frequence_arrosage' => 'Mensuel',
            'type_id' => $type->id,
        ])
        ->assertNotFound();

    $this->assertDatabaseHas('plantes', [
        'id' => $plante->id,
        'nom' => 'Plante privée',
        'user_id' => $owner->id,
    ]);
});

test('a user can delete a plant in their own garden', function () {
    $user = User::factory()->create();
    $type = Type::factory()->create();
    $plante = $user->plantes()->create([
        'nom' => 'Plante à supprimer',
        'description' => 'Une plante de test.',
        'exposition' => 'Soleil',
        'frequence_arrosage' => 'Hebdomadaire',
        'type_id' => $type->id,
    ]);

    $this->actingAs($user)
        ->delete(route('jardin.destroy', $plante->id))
        ->assertRedirect(route('jardin.index'));

    $this->assertDatabaseMissing('plantes', [
        'id' => $plante->id,
    ]);
});

test('a user cannot delete another user’s plant', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $type = Type::factory()->create();
    $plante = $owner->plantes()->create([
        'nom' => 'Plante privée',
        'description' => 'Une plante de test.',
        'exposition' => 'Soleil',
        'frequence_arrosage' => 'Hebdomadaire',
        'type_id' => $type->id,
    ]);

    $this->actingAs($otherUser)
        ->delete(route('jardin.destroy', $plante->id))
        ->assertNotFound();

    $this->assertDatabaseHas('plantes', [
        'id' => $plante->id,
        'user_id' => $owner->id,
    ]);
});
