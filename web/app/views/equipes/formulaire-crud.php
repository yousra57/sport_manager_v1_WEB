<?php
// Formulaire commun à l'ajout et à la modification d'une équipe.
// Variables reçues du contrôleur : $titre, $modification, $equipe, $erreurs, $joueurs
$modification = $modification ?? false;
$erreurs = $erreurs ?? [];
$joueurs = $joueurs ?? [];

// Joueurs disponibles = non blessés (ce sont eux qui comptent pour jouer un match)
$disponibles = count(array_filter($joueurs, static fn(array $j): bool => !$j['est_blesse']));
?>
<p class="retour"><a href="<?= url('equipes') ?>">← Toutes les équipes</a></p>
<h1><?= e($titre) ?></h1>

<?php if ($erreurs !== []): ?>
    <ul class="form-erreurs">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<!-- Formulaire principal : nom et couleurs -->
<form method="POST" class="joueur-form">
    <!-- Jeton de sécurité (le projet vérifie le CSRF sur tous les POST) -->
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

    <label>Nom de l'équipe
        <input type="text" name="nom_equipe" maxlength="100" required value="<?= e($equipe['nom_equipe'] ?? '') ?>">
    </label>
    <span></span> <!-- case vide pour garder les couleurs sur la ligne suivante -->

    <label>Couleur principale
        <!-- type="color" affiche un sélecteur de couleur et envoie une valeur #RRGGBB -->
        <input type="color" name="couleur" value="<?= e($equipe['couleur'] ?? '#1f4fd8') ?>">
    </label>
    <label>Couleur secondaire
        <input type="color" name="couleur_secondaire" value="<?= e($equipe['couleur_secondaire'] ?? '#ffffff') ?>">
    </label>

    <div class="joueur-form-actions">
        <a href="<?= url('equipes') ?>">Annuler</a>
        <button type="submit" class="crud-ajout"><?= $modification ? 'Enregistrer' : 'Ajouter' ?></button>
    </div>
</form>

<?php if ($modification): ?>
    <!-- Rappel de la règle : il faut au moins 7 joueurs disponibles dont un gardien pour jouer un match -->
    <?php $gardiens = count(array_filter($joueurs, static fn(array $j): bool => !$j['est_blesse'] && $j['poste_nom'] === 'Gardien')); ?>
    <p class="form-info <?= ($disponibles < 7 || $gardiens < 1) ? 'alerte' : '' ?>">
        <?= $disponibles ?> joueur(s) disponible(s) dont <?= $gardiens ?> gardien(s).
        Il en faut au moins 7, dont 1 gardien, pour jouer un match.
    </p>

    <!-- Les boutons "Retirer" sont des formulaires séparés, placés APRÈS le formulaire principal :
         en HTML, on ne peut pas mettre un <form> dans un autre <form>. -->
    <h2>Joueurs de l'équipe</h2>
    <?php if ($joueurs === []): ?>
        <p class="vide">Cette équipe n'a aucun joueur.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th class="num">N°</th>
                    <th>Nom</th>
                    <th>Poste</th>
                    <th>État</th>
                    <th class="action"><span class="sr-only">Retirer</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($joueurs as $joueur): ?>
                    <tr>
                        <td class="num"><?= (int) $joueur['numero'] ?></td>
                        <td><?= e($joueur['prenom'] . ' ' . $joueur['nom']) ?></td>
                        <td><?= e($joueur['poste_nom']) ?></td>
                        <td>
                            <?= $joueur['est_blesse']
                                ? '<span class="tag rouge">Blessé</span>'
                                : '<span class="tag vert">Apte</span>' ?>
                        </td>
                        <td class="action">
                            <form action="<?= url('equipe_retirer_joueur') ?>" method="POST"
                                  onsubmit="return confirm('Retirer ce joueur de l\'équipe ? Il deviendra « Sans équipe ».');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="id_equipe" value="<?= (int) $equipe['id'] ?>">
                                <input type="hidden" name="id_joueur" value="<?= (int) $joueur['id'] ?>">
                                <button type="submit" class="supprimer" aria-label="Retirer le joueur de l'équipe">
                                    <i class="fa-solid fa-user-minus"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php else: ?>
    <p class="form-info">⚽ Une équipe doit avoir au moins 7 joueurs, dont 1 gardien, pour jouer un match. Vous pourrez ajouter des joueurs depuis la page Joueurs.</p>
<?php endif; ?>