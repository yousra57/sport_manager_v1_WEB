<?php

// Depuis la racine : php backend/database/seed.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../bootstrap.php';

$pdo = Database::pdo();

// Ne jamais effacer ni compléter implicitement une base déjà utilisée.
foreach (['coach', 'equipe', 'poste', 'joueur', 'affectation', 'blessure', 'matchs', 'participer'] as $table) {
    if ((int) $pdo->query("SELECT COUNT(*) FROM " . $table)->fetchColumn() > 0) {
        fwrite(STDERR, "Import annulé : la table $table contient déjà des données.\n");
        exit(1);
    }
}

$pdo->beginTransaction();
try {
    $coach = $pdo->prepare('INSERT INTO coach (nom, identifiant, mot_de_passe_hash) VALUES (?, ?, ?)');
    $coach->execute(['Coach principal', 'coach', password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT)]);
    $coachId = (int) $pdo->lastInsertId();

    $equipe = $pdo->prepare('INSERT INTO equipe (nom_equipe, date_creation, couleur, couleur_secondaire, id_coach) VALUES (?, ?, ?, ?, ?)');
    $equipes = [];
    foreach ([
        ['Paris FC', '#0055A4', '#EF4135'],
        ['Lyon United', '#1E3A8A', '#F97316'],
        ['Marseille City', '#00AEEF', '#FFFFFF'],
        ['Bordeaux FC', '#7F1734', '#D4AF37'],
    ] as [$nom, $couleur, $secondaire]) {
        $equipe->execute([$nom, '2024-01-01', $couleur, $secondaire, $coachId]);
        $equipes[] = (int) $pdo->lastInsertId();
    }

    $poste = $pdo->prepare('INSERT INTO poste (nom_post) VALUES (?)');
    $postes = [];
    foreach (['Gardien', 'Défenseur', 'Milieu', 'Attaquant'] as $nom) {
        $poste->execute([$nom]);
        $postes[] = (int) $pdo->lastInsertId();
    }

    $joueur = $pdo->prepare('INSERT INTO joueur (prenom, nom, age, vitesse, endurance, technique, force_physique, numero, id_post) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $affectation = $pdo->prepare('INSERT INTO affectation (date_debut, id_equipe, id_joueur) VALUES (?, ?, ?)');
 // Postes : 0 = Gardien, 1 = Défenseur, 2 = Milieu, 3 = Attaquant
    // Les clés 0 à 3 correspondent à l'ordre des équipes créées plus haut
    $donnees = [
        // 0 = équipe de Paris FC : 4-3-3
        0 => [
            ['Mathieu', 'Lacroix', 29, 48, 62, 66, 78, 1, 0],    // Gardien
            ['Antoine', 'Delmas', 26, 84, 86, 68, 66, 2, 1],     // Latéral droit
            ['Baptiste', 'Vidal', 24, 86, 85, 70, 62, 3, 1],     // Latéral gauche
            ['Raphaël', 'Duval', 28, 62, 76, 60, 88, 4, 1],      // Défenseur central
            ['Maxence', 'Perrot', 30, 58, 74, 62, 90, 5, 1],     // Défenseur central
            ['Corentin', 'Marchand', 27, 66, 88, 74, 82, 6, 2],  // Milieu défensif
            ['Julien', 'Besson', 26, 74, 90, 82, 70, 8, 2],      // Milieu relayeur
            ['Théo', 'Lemaire', 25, 76, 78, 92, 60, 10, 2],      // Milieu offensif
            ['Lucas', 'Fabre', 23, 93, 78, 84, 58, 7, 3],        // Ailier droit
            ['Anthony', 'Rivière', 28, 80, 72, 80, 86, 9, 3],    // Avant-centre
            ['Yanis', 'Cordier', 22, 91, 76, 85, 56, 11, 3],     // Ailier gauche
        ],
        // 1 = équipe Lyon United : 4-4-2
        1 => [
            ['Étienne', 'Garnier', 31, 45, 60, 64, 80, 1, 0],    // Gardien
            ['Maxime', 'Chauvin', 25, 85, 84, 66, 64, 2, 1],     // Latéral droit
            ['Hugo', 'Pasquier', 23, 87, 83, 69, 60, 3, 1],      // Latéral gauche
            ['Florent', 'Brunet', 29, 60, 75, 59, 89, 4, 1],     // Défenseur central
            ['Sébastien', 'Colas', 32, 55, 72, 61, 91, 5, 1],    // Défenseur central
            ['Bastien', 'Gaillard', 28, 68, 89, 72, 84, 6, 2],   // Milieu défensif
            ['Dylan', 'Aubert', 24, 90, 80, 78, 57, 7, 2],       // Milieu droit
            ['Valentin', 'Marchal', 26, 72, 87, 83, 72, 8, 2],   // Milieu central
            ['Rayan', 'Meunier', 22, 89, 79, 80, 55, 11, 2],     // Milieu gauche
            ['Nicolas', 'Barre', 27, 78, 70, 78, 87, 9, 3],      // Avant-centre
            ['Kévin', 'Bourgeois', 25, 84, 74, 86, 66, 10, 3],   // Second attaquant
        ],
        // 2 =Marseille City : 3-5-2
        2 => [
            ['Rémi', 'Vasseur', 28, 50, 61, 65, 79, 1, 0],       // Gardien
            ['Damien', 'Giraud', 27, 64, 77, 61, 87, 2, 1],      // Défenseur central
            ['Cédric', 'Lefort', 30, 59, 73, 60, 90, 4, 1],      // Défenseur central
            ['Olivier', 'Mallet', 26, 66, 78, 63, 85, 5, 1],     // Défenseur central
            ['Yoann', 'Carpentier', 25, 85, 92, 72, 64, 3, 2],   // Piston gauche
            ['Alexandre', 'Hamel', 28, 63, 89, 73, 83, 6, 2],    // Milieu défensif
            ['Sofiane', 'Benali', 24, 88, 90, 74, 62, 7, 2],     // Piston droit
            ['Adrien', 'Rolland', 27, 73, 88, 84, 69, 8, 2],     // Milieu relayeur
            ['Pierre', 'Gilbert', 26, 75, 80, 91, 61, 10, 2],    // Milieu offensif
            ['Karim', 'Haddad', 29, 82, 71, 79, 88, 9, 3],       // Avant-centre
            ['Jordan', 'Tessier', 23, 92, 75, 83, 63, 11, 3],    // Attaquant rapide
        ],
        // 3 =Bordeaux FC : 4-2-3-1
        3 => [
            ['Guillaume', 'Prévost', 30, 47, 60, 67, 77, 1, 0],  // Gardien
            ['Léo', 'Renard', 24, 83, 85, 67, 65, 2, 1],         // Latéral droit
            ['Nathan', 'Boucher', 26, 82, 86, 65, 67, 3, 1],     // Latéral gauche
            ['Thibault', 'Leclerc', 28, 61, 75, 58, 89, 4, 1],   // Défenseur central
            ['Romain', 'Dufour', 31, 57, 73, 62, 91, 5, 1],      // Défenseur central
            ['Clément', 'Gillet', 27, 65, 88, 75, 83, 6, 2],     // Milieu défensif
            ['Florian', 'Hubert', 25, 72, 89, 82, 69, 8, 2],     // Milieu relayeur
            ['Mehdi', 'Lopes', 22, 92, 77, 84, 55, 7, 2],        // Ailier droit
            ['Samuel', 'Navarro', 26, 74, 79, 90, 62, 10, 2],    // Meneur de jeu
            ['Eliott', 'Cazal', 21, 90, 76, 82, 57, 11, 2],      // Ailier gauche
            ['Vincent', 'Moulin', 28, 79, 70, 76, 89, 9, 3],     // Avant-centre
        ],
    ];

    foreach ($donnees as $indexEquipe => $joueurs) {
        foreach ($joueurs as $j) {
            $joueur->execute([$j[0], $j[1], $j[2], $j[3], $j[4], $j[5], $j[6], $j[7], $postes[$j[8]]]);
            $joueurId = (int) $pdo->lastInsertId();
            $affectation->execute(['2024-01-01', $equipes[$indexEquipe], $joueurId]);
        }
    }

    $pdo->commit();
    echo "Données de démonstration ajoutées : 4 équipes, 44 joueurs, 4 postes.\n";
} catch (Throwable $exception) {
    $pdo->rollBack();
    throw $exception;
}
