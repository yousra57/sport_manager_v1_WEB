<?php
class HomeController{
    public function index(): void
    {
        $coach = exigerConnexion();
        $coachId = (int) $coach['id_coach'];

        render('home',[
            'titre' => 'Acceuil',
            'coach' => $coach,
            'nombreEquipes' => Equipe::equipeTotal($coachId),
            'dernieresEquipes' => Equipe::latestEquipe($coachId),
            'nombreJoueurs' => Joueur::countPlayers($coachId),
            'nombreBlesses' => Joueur::countInjured($coachId),
            'derniersJoueursBlesses' => Joueur::latestInjured(3, $coachId),
            'nombreMatchs' => Matchs::countMatch($coachId),
        ]);
    }
}
