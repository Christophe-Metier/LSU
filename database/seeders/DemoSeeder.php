<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\Race;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Jeu de données de démonstration : races (chiens, chats, NAC) et quelques animaux.
 * Volontairement absent de DatabaseSeeder : à lancer à la main.
 *
 *   php artisan db:seed --class=DemoSeeder
 *
 * Peut être relancé sans créer de doublons.
 * Poids (kg) et tailles (cm, au garrot ou longueur du corps pour les NAC) : valeurs moyennes indicatives.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->races() as [$espece, $nom, $autresNoms, $gabarit, $poil, $origine, $tete, $poids, $taille, $description, $animaux]) {
            $race = Race::updateOrCreate(['race_nom' => $nom], [
                'race_espece' => $espece,
                'race_autres_noms' => $autresNoms,
                'race_gabarit' => $gabarit,
                'race_type_poil' => $poil,
                'race_origine' => $origine,
                'race_forme_tete' => $tete,
                'race_poids_f' => $poids[0],
                'race_poids_m' => $poids[1],
                'race_taille_f' => $taille[0],
                'race_taille_m' => $taille[1],
                'race_description' => $description,
                'race_image' => 'images/races/'.Str::slug($nom).'.jpg',
            ]);

            foreach ($animaux as $animal) {
                Animal::updateOrCreate(['animal_nom' => $animal], ['race_id' => $race->id]);
            }
        }
    }

    /**
     * [espèce, nom, autres noms, gabarit, poil, origine, forme de tête, [poids f, poids m], [taille f, taille m], description, [animaux]]
     */
    private function races(): array
    {
        return [
            // ---------- Chiens ----------
            ['chien', 'Labrador Retriever', 'Labrador', 'grand', 'court', 'Royaume-Uni', 'Mésocéphale', [30, 33], [55, 57], 'Chien sociable et facile à éduquer, il adore l\'eau et les jeux.', ['Rex', 'Nala']],
            ['chien', 'Golden Retriever', 'Golden', 'grand', 'long', 'Royaume-Uni', 'Mésocéphale', [29, 33], [53, 58], 'Doux et patient, excellent avec les enfants. Son poil demande un brossage régulier.', ['Sunny']],
            ['chien', 'Berger Allemand', 'Berger d\'Alsace', 'grand', 'court', 'Allemagne', 'Mésocéphale', [27, 35], [58, 63], 'Intelligent, loyal et protecteur, il a besoin d\'activité quotidienne.', ['Oslo']],
            ['chien', 'Bouvier Bernois', 'Berner Sennenhund', 'grand', 'long', 'Suisse', 'Mésocéphale', [42, 48], [62, 66], 'Un grand calme très doux, attaché à sa famille. Supporte mal la chaleur.', []],
            ['chien', 'Boxer', 'Boxer allemand', 'grand', 'court', 'Allemagne', 'Brachycéphale', [25, 30], [55, 60], 'Joueur et protecteur, très proche des enfants. Il garde une âme de chiot longtemps.', ['Tyson']],
            ['chien', 'Dalmatien', 'Braque de Bengale', 'grand', 'court', 'Croatie', 'Mésocéphale', [24, 27], [56, 60], 'Endurant et joyeux, il a besoin de beaucoup d\'exercice.', []],
            ['chien', 'Husky Sibérien', 'Husky', 'moyen', 'long', 'Russie', 'Mésocéphale', [16, 23], [53, 58], 'Sportif et indépendant, il aime courir et supporte mal la solitude.', ['Loki']],
            ['chien', 'Border Collie', 'Colley de bordure', 'moyen', 'long', 'Royaume-Uni', 'Mésocéphale', [16, 19], [50, 53], 'Champion d\'intelligence et d\'endurance, il lui faut des activités variées.', []],
            ['chien', 'Berger Australien', 'Aussie', 'moyen', 'long', 'États-Unis', 'Mésocéphale', [18, 25], [48, 55], 'Énergique et très attaché à son maître, idéal pour les familles sportives.', ['Maya']],
            ['chien', 'Cocker Spaniel Anglais', 'Cocker', 'moyen', 'long', 'Royaume-Uni', 'Mésocéphale', [13, 14.5], [38, 41], 'Gai et affectueux, ses longues oreilles demandent un entretien régulier.', []],
            ['chien', 'Beagle', 'Beagle anglais', 'moyen', 'court', 'Royaume-Uni', 'Mésocéphale', [10, 11], [35, 38], 'Joyeux et curieux, il s\'entend avec tout le monde.', ['Filou']],
            ['chien', 'Caniche Moyen', 'Poodle', 'moyen', 'long', 'France', 'Dolichocéphale', [11, 13], [38, 42], 'Très intelligent, il perd peu de poils mais demande un toilettage régulier.', []],
            ['chien', 'Shiba Inu', 'Shiba', 'moyen', 'court', 'Japon', 'Mésocéphale', [8, 10], [37, 40], 'Propre et indépendant, presque félin, au caractère bien affirmé.', []],
            ['chien', 'Bouledogue Français', 'Frenchie', 'petit', 'court', 'France', 'Brachycéphale', [10, 12], [30, 33], 'Calme et câlin, idéal en ville. Sensible à la chaleur.', ['Gaston']],
            ['chien', 'Carlin', 'Pug', 'petit', 'court', 'Chine', 'Brachycéphale', [6.5, 8], [25, 30], 'Comique et très affectueux, il adore la compagnie. Sensible à la chaleur.', []],
            ['chien', 'Cavalier King Charles', 'Cavalier', 'petit', 'long', 'Royaume-Uni', 'Brachycéphale', [6, 8], [30, 32], 'Très doux, il s\'adapte à tous les foyers mais n\'aime pas rester seul.', ['Charly']],
            ['chien', 'Bichon Frisé', 'Bichon à poil frisé', 'petit', 'long', 'France / Belgique', 'Mésocéphale', [4.5, 5.5], [26, 28], 'Gai et câlin, il perd peu de poils mais demande un toilettage régulier.', []],
            ['chien', 'Shih Tzu', 'Chien chrysanthème', 'petit', 'long', 'Tibet', 'Brachycéphale', [5, 6.5], [25, 27], 'Calme et attachant, parfait en appartement. Brossage quotidien.', []],
            ['chien', 'Yorkshire Terrier', 'Yorkie', 'petit', 'long', 'Royaume-Uni', 'Mésocéphale', [2.5, 3], [20, 23], 'Minuscule mais courageux, vif et très attaché à son maître.', ['Pixel']],
            ['chien', 'Chihuahua', 'Chi', 'petit', 'court', 'Mexique', 'Tête en pomme', [2, 2.5], [18, 20], 'Plein de caractère, très attaché à son maître. Peu adapté aux jeunes enfants.', []],
            ['chien', 'Jack Russell Terrier', 'Jack Russell', 'petit', 'court', 'Royaume-Uni', 'Mésocéphale', [6, 6.5], [27, 29], 'Un concentré d\'énergie, vif et têtu.', []],
            ['chien', 'Teckel', 'Dachshund', 'petit', 'court', 'Allemagne', 'Dolichocéphale', [7, 9], [20, 23], 'Courageux et malin, au dos fragile : à ménager dans les escaliers.', ['Saucisse']],

            // ---------- Chats ----------
            ['chat', 'Européen', 'Chat de gouttière', 'moyen', 'court', 'Europe', 'Ronde', [3.5, 5], [25, 28], 'Robuste et adaptable, un excellent premier chat.', ['Minou', 'Caramel']],
            ['chat', 'British Shorthair', 'British bleu', 'moyen', 'court', 'Royaume-Uni', 'Ronde', [4, 6], [28, 32], 'Placide et indépendant, il supporte bien la vie en intérieur.', ['Winston']],
            ['chat', 'Chartreux', 'Chat des Chartreux', 'moyen', 'court', 'France', 'Ronde', [3.5, 6], [28, 32], 'Discret, calme et très attaché à sa famille.', []],
            ['chat', 'Bleu Russe', 'Russian Blue', 'moyen', 'court', 'Russie', 'Mésocéphale', [3, 5], [25, 28], 'Réservé avec les inconnus mais très doux avec les siens.', []],
            ['chat', 'Siamois', 'Thai', 'moyen', 'court', 'Thaïlande', 'Dolichocéphale', [3, 4.5], [25, 28], 'Bavard et joueur, il cherche sans cesse le contact.', ['Mistigri']],
            ['chat', 'Abyssin', 'Aby', 'moyen', 'court', 'Éthiopie', 'Mésocéphale', [3, 4.5], [25, 28], 'Curieux et très actif, il aime grimper partout.', []],
            ['chat', 'Bengal', 'Bengal', 'moyen', 'court', 'États-Unis', 'Mésocéphale', [3.5, 5.5], [25, 30], 'Sportif au pelage tacheté, il a besoin de beaucoup de jeux.', []],
            ['chat', 'Scottish Fold', 'Fold', 'moyen', 'court', 'Écosse', 'Ronde', [3, 5], [25, 28], 'Doux et calme, reconnaissable à ses oreilles pliées.', []],
            ['chat', 'Exotic Shorthair', 'Exotic', 'moyen', 'court', 'États-Unis', 'Brachycéphale', [3.5, 5.5], [25, 30], 'Un « persan à poil court » : calme et facile à entretenir.', []],
            ['chat', 'Devon Rex', 'Rex', 'petit', 'court', 'Royaume-Uni', 'Mésocéphale', [2.5, 4], [23, 27], 'Espiègle et affectueux, au poil frisé qui tombe peu.', []],
            ['chat', 'Sphynx', 'Chat nu', 'moyen', 'court', 'Canada', 'Dolichocéphale', [3, 4.5], [25, 28], 'Sans poil, très chaleureux. Demande des bains réguliers.', []],
            ['chat', 'Persan', 'Chat persan', 'moyen', 'long', 'Iran', 'Brachycéphale', [3.5, 5], [25, 30], 'Le plus calme des chats. Son long poil demande un brossage quotidien.', ['Pacha']],
            ['chat', 'Sacré de Birmanie', 'Birman', 'moyen', 'long', 'France', 'Mésocéphale', [3.5, 5], [25, 28], 'Doux et sociable, aux yeux bleus et « gants » blancs.', []],
            ['chat', 'Angora Turc', 'Angora', 'moyen', 'long', 'Turquie', 'Dolichocéphale', [3, 4.5], [25, 28], 'Élégant et vif, au poil soyeux qui s\'emmêle peu.', []],
            ['chat', 'Ragdoll', 'Ragdoll', 'grand', 'long', 'États-Unis', 'Mésocéphale', [4.5, 7], [28, 33], 'Très câlin et paisible, il se laisse porter comme une poupée.', []],
            ['chat', 'Maine Coon', 'Coon cat', 'grand', 'long', 'États-Unis', 'Mésocéphale', [5.5, 8], [30, 38], 'Un géant doux et joueur, sociable avec toute la famille.', ['Simba']],
            ['chat', 'Norvégien', 'Skogkatt', 'grand', 'long', 'Norvège', 'Mésocéphale', [4, 6.5], [30, 35], 'Robuste et indépendant, il aime grimper et sortir.', []],
            ['chat', 'Sibérien', 'Chat des forêts sibériennes', 'grand', 'long', 'Russie', 'Ronde', [4, 6], [28, 33], 'Costaud et affectueux, au pelage épais adapté au froid.', []],

            // ---------- NAC ----------
            ['nac', 'Lapin bélier', 'Bélier nain', 'petit', 'court', 'Pays-Bas', 'Ronde', [1.8, 2], [20, 22], 'Lapin aux oreilles tombantes, doux et calme.', ['Panpan']],
            ['nac', 'Lapin nain', 'Nain de couleur', 'petit', 'court', 'Pays-Bas', 'Ronde', [1, 1.2], [18, 20], 'Petit lapin vif et curieux, à adopter de préférence à deux.', []],
            ['nac', 'Lapin Rex', 'Castorrex', 'moyen', 'court', 'France', 'Ronde', [3, 3.5], [30, 35], 'Au poil velouté, calme et facile à manipuler.', []],
            ['nac', 'Lapin Angora', 'Angora', 'moyen', 'long', 'Turquie', 'Ronde', [2.5, 3.5], [28, 32], 'Très doux, mais son long poil demande un brossage quotidien.', []],
            ['nac', 'Cochon d\'Inde', 'Cobaye', 'petit', 'court', 'Amérique du Sud', 'Ronde', [0.9, 1.1], [20, 25], 'Petit rongeur sociable, à adopter de préférence à deux.', ['Noisette', 'Biscotte']],
            ['nac', 'Cochon d\'Inde Péruvien', 'Péruvien', 'petit', 'long', 'Pérou', 'Ronde', [0.9, 1.1], [20, 25], 'Cobaye au très long poil, qui demande un entretien régulier.', []],
            ['nac', 'Chinchilla', 'Chinchilla lanigera', 'petit', 'long', 'Chili', 'Ronde', [0.45, 0.6], [25, 30], 'Animal nocturne au pelage très dense, qui prend des bains de sable.', []],
            ['nac', 'Rat domestique', 'Rat brun', 'petit', 'court', 'Europe', 'Allongée', [0.25, 0.45], [20, 25], 'Intelligent, propre et très sociable. Vit 2 à 3 ans.', ['Ratatouille']],
            ['nac', 'Souris domestique', 'Souris de compagnie', 'petit', 'court', 'Europe', 'Allongée', [0.02, 0.03], [7, 10], 'Minuscule et active, surtout la nuit. Vit 1 à 2 ans.', []],
            ['nac', 'Hamster doré', 'Hamster syrien', 'petit', 'court', 'Syrie', 'Ronde', [0.12, 0.15], [13, 18], 'Solitaire et nocturne : un seul par cage.', []],
            ['nac', 'Gerbille de Mongolie', 'Gerbille', 'petit', 'court', 'Mongolie', 'Allongée', [0.05, 0.06], [10, 12], 'Active le jour, propre et sociable, elle vit en groupe.', []],
            ['nac', 'Furet', 'Mustela furo', 'petit', 'court', 'Europe', 'Allongée', [0.6, 1.5], [35, 45], 'Joueur et curieux, carnivore strict. Il dort beaucoup mais déborde d\'énergie au réveil.', ['Zorro']],
            ['nac', 'Perruche ondulée', 'Perruche australienne', 'petit', 'plumes', 'Australie', 'Bec court', [0.03, 0.04], [17, 20], 'Gaie et bavarde, elle vit mieux en couple.', ['Kiwi']],
            ['nac', 'Calopsitte', 'Perruche calopsitte', 'petit', 'plumes', 'Australie', 'Bec court', [0.08, 0.1], [30, 33], 'Affectueuse et siffleuse, elle aime le contact.', []],
            ['nac', 'Canari', 'Serin des Canaries', 'petit', 'plumes', 'Îles Canaries', 'Bec court', [0.02, 0.03], [12, 14], 'Chanteur discret, il se contente d\'être observé.', []],
            ['nac', 'Agame barbu', 'Pogona', 'moyen', 'écailles', 'Australie', 'Triangulaire', [0.3, 0.5], [45, 55], 'Lézard calme et curieux, il a besoin de chaleur et d\'UVB.', []],
            ['nac', 'Gecko léopard', 'Eublepharis macularius', 'petit', 'écailles', 'Pakistan', 'Triangulaire', [0.05, 0.08], [20, 25], 'Petit lézard nocturne, facile à maintenir pour débuter.', []],
            ['nac', 'Python royal', 'Python regius', 'grand', 'écailles', 'Afrique de l\'Ouest', 'Triangulaire', [1.2, 1.8], [100, 150], 'Serpent calme et discret, qui peut vivre plus de 30 ans.', []],
        ];
    }
}
