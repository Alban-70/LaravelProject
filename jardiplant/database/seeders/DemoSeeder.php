<?php

namespace Database\Seeders;

use App\Models\Type;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    // firstOrCreate : relancer le seeder n'efface rien et ne crée pas de doublon.
    public function run(): void
    {
        $camille = User::firstOrCreate(['email' => 'camille@example.com'], ['name' => 'Camille', 'password' => 'password']);
        $leo = User::firstOrCreate(['email' => 'leo@example.com'], ['name' => 'Léo', 'password' => 'password']);

        // Propriétaire, nom, type, exposition, arrosage, description, conseil de l'autre utilisateur
        $plantes = [
            [$camille, 'Lavande', 'Fleur', 'Soleil', 'Tous les 15 jours', 'Plante méditerranéenne aux épis violets très parfumés, qui attire les abeilles.', 'Taillez-la après la floraison, sans couper dans le vieux bois.'],
            [$leo, 'Rosier', 'Fleur', 'Soleil', 'Une fois par semaine', 'Arbuste à fleurs parfumées, en massif ou contre un mur.', 'Arrosez au pied sans mouiller les feuilles, pour éviter les maladies.'],
            [$camille, 'Olivier', 'Arbre', 'Soleil', 'Une fois par mois', 'Arbre au feuillage argenté persistant, qui pousse aussi bien en pot.', 'En pot, rentrez-le ou protégez-le pendant les fortes gelées.'],
            [$leo, 'Érable du Japon', 'Arbre', 'Mi-ombre', 'Une fois par semaine', 'Petit arbre décoratif dont les feuilles rougissent en automne.', 'Placez-le à l’abri du vent et du soleil de l’après-midi.'],
            [$camille, 'Tomate cerise', 'Légume', 'Soleil', 'Tous les 2 jours', 'Plant productif qui donne des petits fruits sucrés tout l’été.', 'Installez un tuteur dès la plantation.'],
            [$leo, 'Courgette', 'Légume', 'Soleil', 'Tous les 2 jours', 'Légume d’été facile à cultiver, qui demande de la place.', 'Récoltez les courgettes jeunes, la plante en produira davantage.'],
            [$camille, 'Basilic', 'Aromatique', 'Soleil', 'Tous les 2 jours', 'Herbe aromatique parfaite avec les tomates et les pâtes.', 'Coupez les fleurs dès qu’elles apparaissent pour garder de belles feuilles.'],
            [$leo, 'Menthe', 'Aromatique', 'Mi-ombre', 'Deux fois par semaine', 'Plante fraîche et vigoureuse, idéale pour le thé.', 'Gardez-la en pot, sinon elle envahit tout le jardin.'],
            [$camille, 'Monstera', 'Plante d’intérieur', 'Lumière indirecte', 'Une fois par semaine', 'Grande plante tropicale aux feuilles découpées.', 'Laissez sécher la terre en surface entre deux arrosages.'],
            [$leo, 'Aloe vera', 'Plante d’intérieur', 'Lumière vive', 'Tous les 15 jours', 'Plante grasse qui stocke l’eau dans ses feuilles épaisses.', 'Utilisez un pot percé : l’excès d’eau fait pourrir les racines.'],
        ];

        foreach ($plantes as [$user, $nom, $type, $exposition, $arrosage, $description, $conseil]) {
            $plante = $user->plantes()->firstOrCreate(['nom' => $nom], [
                'description' => $description,
                'exposition' => $exposition,
                'frequence_arrosage' => $arrosage,
                'type_id' => Type::where('nom', $type)->firstOrFail()->id,
            ]);

            $plante->conseils()->firstOrCreate([
                'contenu' => $conseil,
                'user_id' => $user->is($camille) ? $leo->id : $camille->id,
            ]);
        }
    }
}
