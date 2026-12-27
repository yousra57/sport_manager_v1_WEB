<?php
class ProfilController
{
    public function index(): void
    {
        $coach = exigerConnexion();
        $coachId = (int) $coach['id_coach'];

        $nom = (string) ($coach['nom'] ?? '');
        $identifiant = (string) ($coach['identifiant'] ?? '');
        $erreurProfil = null;
        $messageSucces = isset($_GET['maj']) ? 'Vos informations ont bien été mises à jour.' : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? 'modifier_profil';

            if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
                http_response_code(400);
                $erreurProfil = 'La session du formulaire a expiré. Veuillez réessayer.';
            } elseif ($action === 'supprimer_compte') {
                AuthCoach::supprimerCompte($coachId);
                fermerSessionCoach();
                rediriger(url('connexion', ['supprime' => 1]));
            } else {
                $nom = trim((string) ($_POST['nom'] ?? ''));
                $identifiant = trim((string) ($_POST['identifiant'] ?? ''));

                if ($nom === '' || mb_strlen($nom) > 100) {
                    http_response_code(400);
                    $erreurProfil = 'Veuillez saisir un nom valide (100 caractères maximum).';
                } elseif ($identifiant === '' || mb_strlen($identifiant) > 50) {
                    http_response_code(400);
                    $erreurProfil = 'Veuillez saisir un identifiant valide (50 caractères maximum).';
                } else {
                    $coachMisAJour = AuthCoach::mettreAJourProfil($coachId, $nom, $identifiant);
                    if ($coachMisAJour === null) {
                        http_response_code(409);
                        $erreurProfil = 'Cet identifiant est déjà utilisé.';
                    } else {
                        rediriger(url('profil', ['maj' => 1]));
                    }
                }
            }
        }

        render('profil', [
            'titre' => 'Profil',
            'coach' => $coach,
            'nom' => $nom,
            'identifiant' => $identifiant,
            'erreurProfil' => $erreurProfil,
            'messageSucces' => $messageSucces,
            'nombreEquipes' => Equipe::equipeTotal($coachId),
            'nombreJoueurs' => Joueur::countPlayers($coachId),
            'nombreBlesses' => Joueur::countInjured($coachId),
        ]);
    }
}