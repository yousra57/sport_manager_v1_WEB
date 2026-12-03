<?php
class ProfilController{
    public function index(): void
    {
        $coach = exigerConnexion();

        render('profil',[
            'titre' => 'Profil',
            'coach' => $coach,
            'nombreEquipes' => Equipe::equipeTotal(),
            'nombreJoueurs' => Joueur::countPlayers(),
            'nombreBlesses' => Joueur::countInjured(),
        ]);
    }
}