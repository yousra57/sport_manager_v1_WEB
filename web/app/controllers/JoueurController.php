<?php

class JoueurController
{
    public function index(): void
    {
        render('joueurs/index', [
            'titre' => 'Joueurs',
            'joueurs' => Joueur::all(),
        ]);
    }

    public function show(?int $id): void
    {
        $joueur = $id ? Joueur::find($id) : null;
        if (!$joueur) {
            notFound("Ce joueur n'existe pas."); // message d'erreur si le joueur n'existe pas
            return;
        }

        render('joueurs/show', [
            'titre' => $joueur['prenom'] . ' ' . $joueur['nom'],
            'joueur' => $joueur,
            'equipe' => $joueur['equipe_id'] !== null ? Equipe::find((int) $joueur['equipe_id']) : null,
        ]);
    }
// ---- Fonction pour le formulaire CRUD des joueurs -----
    public function formulaire(?int $id): void
    {
        $joueur = $id ? Joueur::find($id) : null;
        if ($_GET['p'] === 'joueur_modifier' && !$joueur) {
            notFound("Ce joueur n'existe pas.");
            return;
        }

        render('joueurs/formulaire-crud', [
            'titre' => $joueur ? 'Modifier le joueur' : 'Ajouter un joueur',
            'joueur' => $joueur,
            'postes' => Joueur::postes(),
            'equipes' => Equipe::all(),
        ]);
    }
}
