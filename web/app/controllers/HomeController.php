<?php
class HomeController{
    public function index(): void
    {
        $coach = exigerConnexion();

        render('home',[
            'titre' => 'Acceuil',
            'coach' => $coach,
            'nombreEquipes' => Equipe::equipeTotal(),
            'dernieresEquipes' => Equipe::latestEquipe(),
            'nombreJoueurs' => Joueur::countPlayers(),
            'nombreBlesses' => Joueur::countInjured(),
            'derniersJoueursBlesses' => Joueur::latestInjured(),
            'nombreMatchs' => Matchs::countMatch(),
        ]);
    }
}
