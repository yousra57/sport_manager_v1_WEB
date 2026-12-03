<?php
class ProfilController{
    public function index(): void
    {
        $coach = exigerConnexion();
        $coachId = (int) $coach['id_coach'];

        render('profil',[
            'titre' => 'Profil',
            'coach' => $coach,
            'nombreEquipes' => Equipe::equipeTotal($coachId),
            'nombreJoueurs' => Joueur::countPlayers($coachId),
            'nombreBlesses' => Joueur::countInjured($coachId),
        ]);
    }
}