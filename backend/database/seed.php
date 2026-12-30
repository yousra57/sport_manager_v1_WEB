<?php

// Depuis la racine : php backend/database/seed.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../bootstrap.php';

$pdo = Database::pdo();

// Sérialiser les exécutions du seed sur cette base.
$verrou = $pdo->query("SELECT CONCAT('seed:', SHA2(DATABASE(), 224))")->fetchColumn();
$prendreVerrou = $pdo->prepare('SELECT GET_LOCK(?, 10)');
$prendreVerrou->execute([$verrou]);
if ((int) $prendreVerrou->fetchColumn() !== 1) {
    fwrite(STDERR, "Le seed n’a pas pu obtenir le verrou d’import. Réessaie dans quelques secondes.\n");
    exit(1);
}
$prendreVerrou->closeCursor();

try {
    $pdo->beginTransaction();
    $ajouts = ['coach' => 0, 'équipes' => 0, 'postes' => 0, 'joueurs' => 0, 'affectations' => 0];

    $coachId = $pdo->query("SELECT id_coach FROM coach ORDER BY (identifiant = 'coach') DESC, id_coach LIMIT 1")->fetchColumn();
    if ($coachId === false) {
        $coach = $pdo->prepare('INSERT INTO coach (nom, identifiant, mot_de_passe_hash) VALUES (?, ?, ?)');
        $coach->execute(['Coach principal', 'coach', password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT)]);
        $coachId = $pdo->lastInsertId();
        $ajouts['coach']++;
    }

    $chercherEquipe = $pdo->prepare('SELECT id_equipe FROM equipe WHERE nom_equipe = ? ORDER BY id_equipe LIMIT 1');
    $equipe = $pdo->prepare('INSERT INTO equipe (nom_equipe, date_creation, couleur, couleur_secondaire, id_coach) VALUES (?, ?, ?, ?, ?)');
    $equipes = [];
    foreach ([
        ['Paris FC', '#0055A4', '#EF4135'],
        ['Olympique lyonnais', '#1E3A8A', '#F97316'],
        ['Marseille City', '#00AEEF', '#FFFFFF'],
        ['Bordeaux FC', '#7F1734', '#D4AF37'],
    ] as [$nom, $couleur, $secondaire]) {
        $chercherEquipe->execute([$nom]);
        $equipeId = $chercherEquipe->fetchColumn();
        if ($equipeId === false) {
            $equipe->execute([$nom, '2024-01-01', $couleur, $secondaire, $coachId]);
            $equipeId = $pdo->lastInsertId();
            $ajouts['équipes']++;
        }
        $equipes[] = (int) $equipeId;
    }

    $chercherPoste = $pdo->prepare('SELECT id_post FROM poste WHERE nom_post = ? ORDER BY id_post LIMIT 1');
    $poste = $pdo->prepare('INSERT INTO poste (nom_post) VALUES (?)');
    $postes = [];
    foreach (['Gardien', 'Défenseur', 'Milieu', 'Attaquant'] as $nom) {
        $chercherPoste->execute([$nom]);
        $posteId = $chercherPoste->fetchColumn();
        if ($posteId === false) {
            $poste->execute([$nom]);
            $posteId = $pdo->lastInsertId();
            $ajouts['postes']++;
        }
        $postes[] = (int) $posteId;
    }

    $chercherJoueur = $pdo->prepare(
        'SELECT j.id_joueur, EXISTS (
            SELECT 1 FROM affectation a WHERE a.id_joueur = j.id_joueur
        ) AS a_un_historique
        FROM joueur j
        WHERE j.prenom = ? AND j.nom = ?
        ORDER BY a_un_historique DESC, j.id_joueur
        LIMIT 1'
    );
    $joueur = $pdo->prepare('INSERT INTO joueur (prenom, nom, age, vitesse, endurance, technique, force_physique, numero, id_post) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $affectation = $pdo->prepare('INSERT INTO affectation (date_debut, id_equipe, id_joueur) VALUES (?, ?, ?)');
    // Postes : 0 = Gardien, 1 = Défenseur, 2 = Milieu, 3 = Attaquant
    // Les clés 0 à 3 correspondent à l'ordre des équipes ci-dessus.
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
        $equipeId = $equipes[$indexEquipe];
        foreach ($joueurs as [$prenom, $nom, $age, $vitesse, $endurance, $technique, $force, $numero, $indexPoste]) {
            $chercherJoueur->execute([$prenom, $nom]);
            $joueurExistant = $chercherJoueur->fetch();
            if ($joueurExistant === false) {
                $joueur->execute([$prenom, $nom, $age, $vitesse, $endurance, $technique, $force, $numero, $postes[$indexPoste]]);
                $joueurId = $pdo->lastInsertId();
                $ajouts['joueurs']++;
            } else {
                // Conserver l’historique des affectations, y compris les départs et transferts.
                if ($joueurExistant['a_un_historique']) {
                    continue;
                }
                $joueurId = $joueurExistant['id_joueur'];
            }
            $affectation->execute(['2024-01-01', $equipeId, $joueurId]);
            $ajouts['affectations']++;
        }
    }

    $pdo->commit();
    if (array_sum($ajouts) === 0) {
        echo "Les données de démonstration sont déjà présentes. Aucun ajout.\n";
    } else {
        echo "Données de démonstration ajoutées : {$ajouts['coach']} coach, {$ajouts['équipes']} équipe(s), "
            . "{$ajouts['postes']} poste(s), {$ajouts['joueurs']} joueur(s), {$ajouts['affectations']} affectation(s).\n";
    }
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $exception;
} finally {
    $pdo->prepare('SELECT RELEASE_LOCK(?)')->execute([$verrou]);
}
