<?php
// Variables disponibles : $titre, $contenu
$courante = $_GET['p'] ?? (coachConnecte() !== null ? 'home' : 'connexion');
$menu = [
    'home' => ['Accueil', ['home']],
    'match' => ['Match', ['match', 'listMatch']],
    'equipes' => ['Équipes', ['equipes', 'equipe']],
    'joueurs' => ['Joueurs', ['joueurs', 'joueur']],
    'profil' => ['Profil', ['profil']],
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> – Sport Manager</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<?php if (!in_array($courante, ['connexion', 'inscription'], true) && coachConnecte() !== null): ?>
<header class="site-header">
    <div class="wrap">
        <a class="logo" href="<?= url('home') ?>">Sp<i class="fa-solid fa-futbol"></i>rt<span>Manager<span></a>
        <nav>
            <?php foreach ($menu as $page => [$libelle, $pages]): ?>
                <a href="<?= url($page) ?>" class="<?= in_array($courante, $pages, true) ? 'actif' : '' ?>"><?= e($libelle) ?></a>
            <?php endforeach; ?>
            <form method="post" action="<?= e(url('deconnexion')) ?>" class="bouton-deconnexion">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button type="submit">Déconnexion</button>
            </form>
        </nav>
    </div>
</header>
<?php endif; ?>

<main class="wrap">
    <?= $contenu ?>
</main>

<script src="/assets/script.js"></script>
</body>
</html>
