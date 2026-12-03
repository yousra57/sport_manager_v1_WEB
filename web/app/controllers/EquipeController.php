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
}
