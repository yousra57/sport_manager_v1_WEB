<?php

class EquipeController
{
    public function index(): void
    {
        $coachId = (int) exigerConnexion()['id_coach'];

        render('equipes/index', [
            'titre' => 'Équipes',
            'equipes' => Equipe::all($coachId),
        ]);
    }

    public function show(?int $id): void
    {
        $coachId = (int) exigerConnexion()['id_coach'];
        $equipe = $id ? Equipe::find($id, $coachId) : null;
        if (!$equipe) {
            notFound("Cette équipe n'existe pas.");
            return;
        }

        render('equipes/show', [
            'titre' => $equipe['nom_equipe'],
            'equipe' => $equipe,
            'joueurs' => Joueur::byEquipe((int) $equipe['id_equipe'], $coachId),
        ]);
    }

    /** Affiche le formulaire (GET) et enregistre les données (POST), pour l'ajout comme pour la modification. */
    public function formulaire(?int $id): void
    {
        $coachId = (int) exigerConnexion()['id_coach'];

        // Vrai si l'adresse est ?p=equipe_modifier, faux pour ?p=equipe_ajouter
        $modification = ($_GET['p'] ?? '') === 'equipe_modifier';

        // On ne charge l'équipe que si elle appartient à CE coach
        $equipe = $id ? Equipe::find($id, $coachId) : null;
        if ($modification && !$equipe) {
            notFound("Cette équipe n'existe pas.");
            return;
        }

        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Jeton de sécurité : refuse un formulaire venu d'ailleurs ou expiré
            if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
                http_response_code(400);
                $erreurs[] = 'La session du formulaire a expiré. Veuillez réessayer.';
                $donnees = [];
            } else {
                [$donnees, $erreurs] = $this->valider($coachId, $modification ? $id : null);
            }

            if ($erreurs === []) {
                if ($modification) {
                    Equipe::modifier($id, $coachId, $donnees);   // UPDATE
                } else {
                    Equipe::creer($coachId, $donnees);           // INSERT
                }
                rediriger(url('equipes'));   // retour à la liste
            }

            // Erreur : on remet ce que l'utilisateur a saisi dans le formulaire
            $equipe = array_merge($equipe ?? [], $donnees);
        }

        render('equipes/formulaire-crud', [
            'titre' => $modification ? "Modifier l'équipe" : 'Ajouter une équipe',
            'modification' => $modification,
            'equipe' => $equipe,
            'erreurs' => $erreurs,
            // Les joueurs de l'équipe (pour la liste "Retirer"), seulement en modification
            'joueurs' => $modification ? Joueur::byEquipe((int) $id, $coachId) : [],
        ]);
    }

    /** Vérifie le formulaire. Retourne [données nettoyées, liste d'erreurs]. */
    private function valider(int $coachId, ?int $idActuel): array
    {
        $erreurs = [];

        $nom = trim((string) ($_POST['nom_equipe'] ?? ''));
        $couleur = (string) ($_POST['couleur'] ?? '');
        $secondaire = (string) ($_POST['couleur_secondaire'] ?? '');

        // Le nom est obligatoire et limité à 100 caractères (taille de la colonne en base)
        if ($nom === '' || mb_strlen($nom) > 100) {
            $erreurs[] = "Le nom de l'équipe est obligatoire (100 caractères maximum).";
        } elseif (Equipe::nomExiste($coachId, $nom, $idActuel)) {
            // Règle choisie : un coach ne peut pas avoir deux équipes du même nom
            $erreurs[] = 'Vous avez déjà une équipe avec ce nom ⚠️';
        }

        // Une couleur valide ressemble à #1f4fd8 : # suivi de 6 caractères hexadécimaux
        foreach (['couleur' => $couleur, 'couleur secondaire' => $secondaire] as $libelle => $valeur) {
            if (!preg_match('/^#[0-9a-fA-F]{6}$/', $valeur)) {
                $erreurs[] = "La $libelle n'est pas valide.";
            }
        }

        return [['nom_equipe' => $nom, 'couleur' => $couleur, 'couleur_secondaire' => $secondaire], $erreurs];
    }

    /** Interrupteur : active ou désactive une équipe (appelée par le formulaire de la liste, en POST). */
    public function basculer(): void
    {
        $coachId = (int) exigerConnexion()['id_coach'];

        // Uniquement en POST : une simple adresse tapée dans le navigateur ne fait rien
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            rediriger(url('equipes'));
        }
        if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(400);
            notFound('La session du formulaire a expiré. Veuillez réessayer.');
            return;
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null;
        $equipe = $id ? Equipe::find($id, $coachId) : null;   // seulement une équipe de ce coach
        if (!$equipe) {
            notFound("Cette équipe n'existe pas.");
            return;
        }

        // On inverse l'état actuel : actif (1) devient inactif (0) et inversement
        Equipe::definirActif($id, $coachId, (int) $equipe['actif'] !== 1);
        rediriger(url('equipes'));
    }

    /** Retire un joueur de l'équipe (bouton "Retirer" du formulaire de modification). */
    public function retirerJoueur(): void
    {
        $coachId = (int) exigerConnexion()['id_coach'];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            rediriger(url('equipes'));
        }
        if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(400);
            notFound('La session du formulaire a expiré. Veuillez réessayer.');
            return;
        }

        $equipeId = filter_input(INPUT_POST, 'id_equipe', FILTER_VALIDATE_INT) ?: null;
        $joueurId = filter_input(INPUT_POST, 'id_joueur', FILTER_VALIDATE_INT) ?: null;

        // L'équipe doit être à ce coach, et le joueur doit vraiment être dans cette équipe
        $equipe = $equipeId ? Equipe::find($equipeId, $coachId) : null;
        $joueur = $joueurId ? Joueur::find($joueurId, $coachId) : null;
        if (!$equipe || !$joueur || (int) $joueur['equipe_id'] !== $equipeId) {
            notFound("Ce joueur n'est pas dans cette équipe.");
            return;
        }

        Equipe::retirerJoueur($equipeId, $joueurId);
        rediriger(url('equipe_modifier', ['id' => $equipeId]));   // on reste sur le formulaire
    }
}
