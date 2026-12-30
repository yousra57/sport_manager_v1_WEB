<?php
// Contrôleur frontal : toutes les pages passent par ici (index.php?p=...).

require __DIR__ . '/../app/bootstrap.php';

header('Cache-Control: no-store');

$page = $_GET['p'] ?? (coachConnecte() !== null ? 'home' : 'connexion');
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;

if (!in_array($page, ['connexion', 'inscription', 'deconnexion'], true)) {
    exigerConnexion();
}

switch ($page) {
    case 'connexion':
        (new AuthController())->connexion();
        break;
    case 'inscription':
        (new AuthController())->inscription();
        break;
    case 'deconnexion':
        (new AuthController())->deconnexion();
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
    // Suppression d'un joueur : formulaire de la poubelle envoie l'id qui arrivera en POST (dans le corps de la requête) et non dans l'adresse
    // => évite ainsi qu'un simple lien ou un robot puisse supprimer un joueur en visitant une URL
    case 'joueur_supprimer':
        (new JoueurController())->supprimer();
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
