<?php

use App\Models\Conseil;
use App\Models\Plante;
use App\Models\Type;
use App\Models\User;

test('l’accueil affiche uniquement les dernières plantes ajoutées', function () {
    Plante::factory()->create(['nom' => 'Vieux chêne']);
    Plante::factory(4)->create();

    $this->get('/')->assertOk()->assertDontSee('Vieux chêne');
    $this->get('/plantes')->assertOk()->assertSee('Vieux chêne');
});

test('l’accueil et le catalogue vides affichent un message', function () {
    $this->get('/')->assertSee('Aucune plante n’a encore été ajoutée.');
    $this->get('/plantes')->assertSee('Aucune plante ne correspond à votre recherche.');
});

test('le catalogue peut être filtré par type', function () {
    $fleur = Type::factory()->create(['nom' => 'Fleur']);
    $arbre = Type::factory()->create(['nom' => 'Arbre']);
    Plante::factory()->create(['nom' => 'Rose', 'type_id' => $fleur->id]);
    Plante::factory()->create(['nom' => 'Olivier', 'type_id' => $arbre->id]);

    $this->get('/plantes?type='.$fleur->id)->assertSee('Rose')->assertDontSee('Olivier');
    $this->get('/plantes?type=')->assertSee(['Rose', 'Olivier']);
});

test('un visiteur voit la fiche d’une plante sans les actions réservées aux connectés', function () {
    $auteur = User::factory()->create(['name' => 'Alice Martin', 'email' => 'alice@example.com']);
    $plante = Plante::factory()->create(['nom' => 'Rose', 'exposition' => 'Soleil', 'frequence_arrosage' => 'Hebdomadaire']);
    Conseil::factory()->create(['contenu' => 'Arrosez le matin.', 'plante_id' => $plante->id, 'user_id' => $auteur->id]);

    $this->get('/plantes/'.$plante->id)
        ->assertOk()
        ->assertSee(['Rose', 'Soleil', 'Hebdomadaire', 'Arrosez le matin.', 'Alice Martin'])
        ->assertDontSee('alice@example.com')
        ->assertDontSee(['Partager un conseil', 'Modifier', 'Supprimer']);
});

test('seul l’auteur d’un conseil voit les boutons modifier et supprimer', function () {
    $conseil = Conseil::factory()->create();

    $this->actingAs($conseil->user)->get('/plantes/'.$conseil->plante_id)->assertSee(['Modifier', 'Supprimer']);
    $this->actingAs(User::factory()->create())->get('/plantes/'.$conseil->plante_id)->assertDontSee(['Modifier', 'Supprimer']);
});

test('seul le propriétaire d’une plante voit les boutons modifier et supprimer sur sa fiche', function () {
    $plante = Plante::factory()->create();

    $this->actingAs($plante->user)->get('/plantes/'.$plante->id)->assertSee(['Modifier', 'Supprimer']);
    $this->actingAs(User::factory()->create())->get('/plantes/'.$plante->id)->assertDontSee(['Modifier', 'Supprimer']);
});

test('modifier la plante d’un autre affiche une erreur 403 en français', function () {
    $plante = Plante::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get('/jardin/'.$plante->id.'/edit')
        ->assertForbidden()
        ->assertSee('Accès interdit');
});

test('une plante inexistante renvoie une erreur 404', function () {
    $this->get('/plantes/999')->assertNotFound();
});
