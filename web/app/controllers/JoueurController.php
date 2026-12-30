<?php

class JoueurController
{
    public function index(): void
    {
        $coachId = (int) exigerConnexion()['id_coach'];

        render('joueurs/index', [
            'titre' => 'Joueurs',
            'joueurs' => Joueur::all($coachId),
        ]);
    }

    public function show(?int $id): void
    {
        $coachId = (int) exigerConnexion()['id_coach'];
        $joueur = $id ? Joueur::find($id, $coachId) : null;
        if (!$joueur) {
            notFound("Ce joueur n'existe pas."); // message d'erreur si le joueur n'existe pas
            return;
        }

        render('joueurs/show', [
            'titre' => $joueur['prenom'] . ' ' . $joueur['nom'],
            'joueur' => $joueur,
            'equipe' => $joueur['equipe_id'] !== null ? Equipe::find((int) $joueur['equipe_id'], $coachId) : null,
        ]);
    }

    /** Supprime un joueur (appelée par le formulaire de la poubelle, en POST) */
    public function supprimer(): void
    {
        // Id du coach connecté
        $coachId = (int) exigerConnexion()['id_coach'];

        // On refuse tout ce qui n'est pas un POST (par exemple quelqu'un qui tape l'adresse dans le navigateur)
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            rediriger(url('joueurs'));
        }

        // On vérifie le jeton de sécurité envoyé par le formulaire
        if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(400);
            notFound('La session du formulaire a expiré. Veuillez réessayer.');
            return;
        }

        // On lit l'id du joueur et on vérifie que c'est un entier valide
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null;

        // find() avec $coachId ne retourne le joueur que s'il appartient à ce coach
        $joueur = $id ? Joueur::find($id, $coachId) : null;
        if (!$joueur) {
            notFound("Ce joueur n'existe pas.");
            return;
        }

        // Tout est bon : on supprime, puis on retourne à la liste
        Joueur::supprimer($id);
        rediriger(url('joueurs'));
    }

// ---- CRUD : Fonction formulaire des joueurs = affiche le formulaire (GET) et enregistre les données (POST) -----
    public function formulaire(?int $id): void
    {
    // Vrai si l'adresse est ?p=joueur_modifier, faux si c'est ?p=joueur_ajouter
        $modification = ($_GET['p'] ?? '') === 'joueur_modifier';

    // En modification on charge le joueur pour pré-remplir le formulaire
        $joueur = $id ? Joueur::find($id) : null;
        if ($modification && !$joueur) {
            notFound("Ce joueur n'existe pas.");    // id inconnu : page 404
            return;
        }

        $postes = Joueur::postes();   // pour la liste déroulante des postes
        $equipes = Equipe::all();     // pour la liste déroulante des équipes
        $erreurs = [];

    // POST = l'utilisateur vient de cliquer sur "Ajouter" ou "Enregistrer"
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // On vérifie ce qui a été saisi
            [$donnees, $erreurs] = $this->valider($postes, $equipes);

            if ($erreurs === []) {   // Si aucune erreur : on enregistre
                if ($modification) {
                    Joueur::modifier($id, $donnees);   // UPDATE
                } else {
                    Joueur::creer($donnees);           // INSERT
                }
                header('Location: ' . url('joueurs')); // retour à la liste
                exit;                                  // on arrête le script après la redirection
            }

            // Il y a des erreurs : on remet les valeurs saisies dans le formulaire
            // pour que l'utilisateur n'ait pas à tout retaper.
            $joueur = array_merge($joueur ?? [], $donnees, ['equipe_id' => $donnees['id_equipe']]);
        }

    // On affiche la page (la vue est le fichier formulaire-crud.php)
        render('joueurs/formulaire-crud', [
            'titre' => $modification ? 'Modifier le joueur' : 'Ajouter un joueur',
            'modification' => $modification,
            'joueur' => $joueur,
            'postes' => $postes,
            'equipes' => $equipes,
            'erreurs' => $erreurs,
        ]);
    }

    /** Vérification du formulaire : retourne [données nettoyées, liste d'erreurs]. */
    private function valider(array $postes, array $equipes): array
    {
        $erreurs = [];

        // Petite fonction qui lit un nombre dans $_POST et vérifie qu'il est entre $min et $max.
        // $obligatoire = true : le champ ne peut pas être vide.
        $entier = static function (string $champ, int $min, int $max, bool $obligatoire) use (&$erreurs): ?int {
            $brut = trim((string) ($_POST[$champ] ?? ''));   // trim() enlève les espaces autour
            if ($brut === '') {
                if ($obligatoire) {
                    $erreurs[] = "Le champ « $champ » est obligatoire.";
                }
                return null;   // null = champ vide (sera enregistré comme NULL en base)
            }
            // filter_var vérifie que c'est bien un entier compris entre $min et $max
            $v = filter_var($brut, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
            if ($v === false) {
                $erreurs[] = "Le champ « $champ » doit être un nombre entre $min et $max.";
                return null;
            }
            return $v;
        };

        // On construit le tableau de données propres à enregistrer
        $d = [
            'prenom' => trim((string) ($_POST['prenom'] ?? '')),
            'nom' => trim((string) ($_POST['nom'] ?? '')),
            'age' => $entier('age', 15, 50, false),            // facultatif
            'numero' => $entier('numero', 1, 99, false),       // facultatif
            'vitesse' => $entier('vitesse', 0, 100, true),     // obligatoire
            'endurance' => $entier('endurance', 0, 100, true),
            'technique' => $entier('technique', 0, 100, true),
            'force_physique' => $entier('force_physique', 0, 100, true),
            'id_post' => $entier('id_post', 1, PHP_INT_MAX, true),
            'id_equipe' => $entier('id_equipe', 1, PHP_INT_MAX, false),  // "Sans équipe" = null
        ];

        // Le prénom et le nom ne doivent pas être vides ni dépasser 100 caractères
        foreach (['prenom', 'nom'] as $champ) {
            if ($d[$champ] === '' || mb_strlen($d[$champ]) > 100) {
                $erreurs[] = "Le champ « $champ » est obligatoire (100 caractères maximum).";
            }
        }

        // Le poste choisi doit exister vraiment dans la base
        if ($d['id_post'] !== null && !in_array($d['id_post'], array_map('intval', array_column($postes, 'id_post')), true)) {
            $erreurs[] = 'Ce poste n\'existe pas.';
        }
        // L'équipe choisie doit exister aussi
        if ($d['id_equipe'] !== null && !in_array($d['id_equipe'], array_map('intval', array_column($equipes, 'id')), true)) {
            $erreurs[] = 'Cette équipe n\'existe pas.';
        }

        return [$d, $erreurs];
    }

}