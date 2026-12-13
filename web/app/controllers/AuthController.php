<?php

class AuthController
{
    public function connexion(): void
    {
        if (coachConnecte() !== null) {
            rediriger(url('home'));
        }

        $erreur = null;
        $identifiant = '';
        $message = null;
        if (isset($_GET['supprime'])) {
            $message = 'Votre compte a bien été supprimé.';
        } elseif (isset($_GET['deconnecte'])) {
            $message = 'Vous avez été déconnecté.';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifiant = trim((string) ($_POST['identifiant'] ?? ''));
            $motDePasse = (string) ($_POST['password'] ?? '');

            if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
                http_response_code(400);
                $erreur = 'La session du formulaire a expiré. Veuillez réessayer.';
            } elseif (
                $identifiant === ''
                || mb_strlen($identifiant) > 50
                || $motDePasse === ''
                || strlen($motDePasse) > 72
                || str_contains($motDePasse, "\0")
            ) {
                http_response_code(400);
                $erreur = 'Veuillez saisir un identifiant et un mot de passe valides.';
            } elseif (!AuthCoach::compterTentative($_SERVER['REMOTE_ADDR'] ?? '')) {
                http_response_code(429);
                $erreur = 'Trop de tentatives de connexion! Veuillez réessayer dans 3 minutes.';
            } else {
                try {
                    $session = AuthCoach::connecter($identifiant, $motDePasse);
                    if ($session === null) {
                        http_response_code(401);
                        $erreur = 'Identifiant ou mot de passe incorrect.';
                    } else {
                        ouvrirSessionCoach($session['jeton']);
                        rediriger(url('home'));
                    }
                } catch (Throwable $exception) {
                    error_log('Connexion coach : ' . get_class($exception) . ' (' . $exception->getCode() . ')');
                    http_response_code(500);
                    $erreur = 'Service d’authentification temporairement indisponible.';
                }
            }
        }

        render('auth/connexion', [
            'titre' => 'Connexion',
            'erreur' => $erreur,
            'message' => $message,
            'identifiant' => $identifiant,
        ]);
    }

    public function inscription(): void
    {
        if (coachConnecte() !== null) {
            rediriger(url('home'));
        }

        $erreur = null;
        $nom = '';
        $identifiant = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim((string) ($_POST['name'] ?? ''));
            $identifiant = trim((string) ($_POST['identifiant'] ?? ''));
            $motDePasse = (string) ($_POST['password'] ?? '');
            $confirmation = (string) ($_POST['confirm_password'] ?? '');

            if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
                http_response_code(400);
                $erreur = 'La session du formulaire a expiré. Veuillez réessayer.';
            } elseif ($nom === '' || mb_strlen($nom) > 100) {
                http_response_code(400);
                $erreur = 'Veuillez saisir un nom valide (100 caractères maximum).';
            } elseif ($identifiant === '' || mb_strlen($identifiant) > 50) {
                http_response_code(400);
                $erreur = 'Veuillez saisir un identifiant valide (50 caractères maximum).';
            } elseif (
                strlen($motDePasse) < 8
                || strlen($motDePasse) > 72
                || str_contains($motDePasse, "\0")
            ) {
                http_response_code(400);
                $erreur = 'Le mot de passe doit contenir entre 8 et 72 caractères.';
            } elseif (!hash_equals($motDePasse, $confirmation)) {
                http_response_code(400);
                $erreur = 'Les mots de passe ne correspondent pas.';
            } elseif (!AuthCoach::compterTentative($_SERVER['REMOTE_ADDR'] ?? '')) {
                http_response_code(429);
                $erreur = 'Trop de tentatives. Veuillez réessayer dans quelques minutes.';
            } else {
                try {
                    $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
                    $requete = Database::pdo()->prepare(
                        'INSERT INTO coach (nom, identifiant, mot_de_passe_hash) VALUES (?, ?, ?)'
                    );
                    $requete->execute([$nom, $identifiant, $hash]);

                    $session = AuthCoach::connecter($identifiant, $motDePasse);
                    if ($session !== null) {
                        ouvrirSessionCoach($session['jeton']);
                        rediriger(url('home'));
                    }
                    rediriger(url('connexion'));
                } catch (PDOException $exception) {
                    if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                        http_response_code(409);
                        $erreur = 'Cet identifiant est déjà utilisé.';
                    } else {
                        error_log('Inscription coach : ' . get_class($exception) . ' (' . $exception->getCode() . ')');
                        http_response_code(500);
                        $erreur = 'Impossible de créer le compte pour le moment.';
                    }
                } catch (Throwable $exception) {
                    error_log('Inscription coach : ' . get_class($exception) . ' (' . $exception->getCode() . ')');
                    http_response_code(500);
                    $erreur = 'Impossible de créer le compte pour le moment.';
                }
            }
        }

        render('auth/inscription', [
            'titre' => 'Inscription',
            'erreur' => $erreur,
            'nom' => $nom,
            'identifiant' => $identifiant,
        ]);
    }

    public function deconnexion(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifierCsrf($_POST['csrf_token'] ?? null)) {
            rediriger(coachConnecte() !== null ? url('home') : url('connexion'));
        }

        fermerSessionCoach();
        rediriger(url('connexion', ['deconnecte' => 1]));
    }
}
