<?php
// Contrôleur frontal : toutes les pages passent par ici (index.php?p=...).

require __DIR__ . '/../app/bootstrap.php';

$page = $_GET['p'] ?? 'connexion';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;

switch ($page) {
    case 'connexion':
        render('auth/connexion', ['titre' => 'connexion']);
        break;
    case 'inscription':
        render('auth/inscription', ['titre' => 'inscription']);
        break;
    case 'home':
        (new HomeController())->index();
        break;
    case 'profil':
        (new ProfilController())->index();
        break;
    case 'match':
        (new MatchController())->index();
        break;
    case 'listMatch':
        (new MatchController())->liste();
        break;
    case 'equipes':
        (new EquipeController())->index();
        break;
    case 'equipe':
        (new EquipeController())->show($id);
        break;
    // Page du formulaire en mode AJOUT (pas d'id car le joueur n'existe pas encore)
    case 'joueur_ajouter':
        (new JoueurController())->formulaire(null);
        break;
    // Page du formulaire en mode MODIFICATION (on passe l'id du joueur à modifier)
    case 'joueur_modifier':
        (new JoueurController())->formulaire($id);
        break;
    case 'joueurs':
        (new JoueurController())->index();
        break;
    case 'joueur':
        (new JoueurController())->show($id);
        break;
    default:
        notFound();
}
