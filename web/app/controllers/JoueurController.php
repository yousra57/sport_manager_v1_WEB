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
}
