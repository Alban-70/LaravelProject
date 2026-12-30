<?php

use App\Models\Conseil;
use App\Models\Plante;
use App\Models\Type;
use App\Models\User;

test('guests must log in before adding a gardening tip', function () {
    $this->post(route('conseils.store'), [])
        ->assertRedirect(route('login'));
});

test('only logged-in users see the gardening tip form on the plant page', function () {
    $plante = Plante::factory()->create();

    $this->get(route('plantes.show', $plante))->assertDontSee('Partager un conseil');

    $this->actingAs(User::factory()->create())
        ->get(route('plantes.show', $plante))
        ->assertSee('Partager un conseil');
});

test('a logged-in user can add a tip to a plant and it appears on the plant page', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $type = Type::factory()->create();
    $plante = $user->plantes()->create([
        'nom' => 'Rose',
        'description' => 'Une fleur.',
        'exposition' => 'Soleil',
        'frequence_arrosage' => 'Hebdomadaire',
        'type_id' => $type->id,
    ]);

    $this->actingAs($user)
        ->post(route('conseils.store'), [
            'plante_id' => $plante->id,
            'contenu' => 'Arrosez régulièrement.',
            'user_id' => $otherUser->id,
        ])
        ->assertRedirect(route('plantes.show', $plante));

    $this->assertDatabaseHas('conseils', [
        'plante_id' => $plante->id,
        'user_id' => $user->id,
        'contenu' => 'Arrosez régulièrement.',
    ]);

    $this->assertDatabaseMissing('conseils', [
        'plante_id' => $plante->id,
        'user_id' => $otherUser->id,
    ]);

    $this->get(route('plantes.show', $plante))
        ->assertSee('Arrosez régulièrement.');
});

test('a tip must include content and a plant', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('conseils.store'), [])
        ->assertSessionHasErrors([
            'contenu' => 'Le conseil est obligatoire.',
            'plante_id' => 'La plante est obligatoire.',
        ]);

    $this->assertDatabaseCount('conseils', 0);
});

test('a tip must refer to an existing plant', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('conseils.store'), [
            'plante_id' => 999,
            'contenu' => 'Arrosez régulièrement.',
        ])
        ->assertSessionHasErrors([
            'plante_id' => 'La plante sélectionnée n’existe pas.',
        ]);

    $this->assertDatabaseCount('conseils', 0);
});

test('guests cannot edit update or delete a gardening tip', function () {
    $conseil = Conseil::factory()->create();

    $this->get(route('conseils.edit', $conseil->id))
        ->assertRedirect(route('login'));

    $this->put(route('conseils.update', $conseil->id), [
        'plante_id' => $conseil->plante_id,
        'contenu' => 'Nouveau conseil.',
    ])->assertRedirect(route('login'));

    $this->delete(route('conseils.destroy', $conseil->id))
        ->assertRedirect(route('login'));
});

test('a user can open the edit form for their own tip', function () {
    $user = User::factory()->create();
    $plante = Plante::factory()->create();
    $conseil = $user->conseils()->create([
        'plante_id' => $plante->id,
        'contenu' => 'Arrosez le matin.',
    ]);

    $this->actingAs($user)
        ->get(route('conseils.edit', $conseil->id))
        ->assertOk()
        ->assertSee('Arrosez le matin.');
});

test('a user cannot open another users tip edit form', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $plante = Plante::factory()->create();
    $conseil = $owner->conseils()->create([
        'plante_id' => $plante->id,
        'contenu' => 'Conseil privé.',
    ]);

    $this->actingAs($otherUser)
        ->get(route('conseils.edit', $conseil->id))
        ->assertForbidden();
});

test('a user can update their own tip without changing its author', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $plante = Plante::factory()->create();
    $conseil = $user->conseils()->create([
        'plante_id' => $plante->id,
        'contenu' => 'Ancien conseil.',
    ]);

    $this->actingAs($user)
        ->put(route('conseils.update', $conseil->id), [
            'plante_id' => $plante->id,
            'contenu' => 'Nouveau conseil.',
            'user_id' => $otherUser->id,
        ])
        ->assertRedirect(route('plantes.show', $plante));

    $this->assertDatabaseHas('conseils', [
        'id' => $conseil->id,
        'contenu' => 'Nouveau conseil.',
        'user_id' => $user->id,
    ]);
});

test('a user cannot update another users tip', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $plante = Plante::factory()->create();
    $conseil = $owner->conseils()->create([
        'plante_id' => $plante->id,
        'contenu' => 'Conseil privé.',
    ]);

    $this->actingAs($otherUser)
        ->put(route('conseils.update', $conseil->id), [
            'plante_id' => $plante->id,
            'contenu' => 'Conseil modifié.',
        ])
        ->assertForbidden();

    $this->assertDatabaseHas('conseils', [
        'id' => $conseil->id,
        'contenu' => 'Conseil privé.',
        'user_id' => $owner->id,
    ]);
});

test('a user can delete their own tip', function () {
    $user = User::factory()->create();
    $plante = Plante::factory()->create();
    $conseil = $user->conseils()->create([
        'plante_id' => $plante->id,
        'contenu' => 'Conseil à supprimer.',
    ]);

    $this->actingAs($user)
        ->delete(route('conseils.destroy', $conseil->id))
        ->assertRedirect(route('plantes.show', $plante));

    $this->assertDatabaseMissing('conseils', [
        'id' => $conseil->id,
    ]);
});

test('a user cannot delete another users tip', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $plante = Plante::factory()->create();
    $conseil = $owner->conseils()->create([
        'plante_id' => $plante->id,
        'contenu' => 'Conseil privé.',
    ]);

    $this->actingAs($otherUser)
        ->delete(route('conseils.destroy', $conseil->id))
        ->assertForbidden();

    $this->assertDatabaseHas('conseils', [
        'id' => $conseil->id,
        'user_id' => $owner->id,
    ]);
});
