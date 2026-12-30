<!-- Tableau d'affichage de tous les joueurs, avec un lien vers le détail de chaque joueur. -->
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Liste des joueurs</title>
    </head>

    <body>
    <div class="entete">
        <h1>Joueurs</h1>
    <!-- Bouton d'ajout d'un joueur : redirige vers le formulaire d'ajout -->
        <a href="<?= url('joueur_ajouter') ?>" class="crud-ajout">
            <i class="fa-solid fa-circle-user"></i> Joueur
        </a>
    </div>
        <table>
            <thead>
                <tr>    
                    <th class="num">N°</th>
                    <th>Nom</th>
                    <th>Équipe</th>
                    <th>Poste</th>
                    <th class="num">Âge</th>
                    <th>État</th>
                    <th class="action"><span class="sr-only">Modifier</span></th>
                    <th class="action"><span class="sr-only">Supprimer</span></th>
                </tr>
            </thead>

            <tbody>
                <?php if ($joueurs === []): ?>
                    <tr>
                        <td colspan="8" class="vide">Aucun joueur dans vos équipes pour le moment.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($joueurs as $joueur): ?>
                        <tr>
                            <td class="num">
                                <?= (int) $joueur['numero'] ?>
                            </td>
                            <td>
                                <a href="<?= url('joueur', ['id' => $joueur['id']]) ?>">
                                    <?= e($joueur['prenom'] . ' ' . $joueur['nom']) ?>
                                </a>
                            </td>
                            <td>
                                <?php if ($joueur['equipe_id'] !== null): ?>
                                    <a href="<?= url('equipe', ['id' => $joueur['equipe_id']]) ?>">
                                        <?= e($joueur['equipe_nom']) ?>
                                    </a>
                                <?php else: ?>
                                    Sans équipe
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= e($joueur['poste_nom']) ?>
                            </td>
                            <td class="num">
                                <?= (int) $joueur['age'] ?>
                            </td>
                            <td>
                                <?= $joueur['est_blesse'] 
                                    ? '<span class="tag rouge">Blessé</span>' 
                                    : '<span class="tag vert">Apte</span>' ?>
                            </td>
                            <!-- CRUD : bouton de modification du joueur -->
                            <td class="action">
                                <a href="<?= url('joueur_modifier', ['id' => $joueur['id']]) ?>" class="modifier" aria-label="Modifier le joueur">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                            </td>
                            <!-- CRUD : bouton de suppression du joueur -->
                            <td class="action">
                        <!-- onsubmit = avant l'envoi, une fenêtre demande confirmation
                        "return confirm(...)" = renvoie true (OK) ou false (Annuler - bloque l'envoi) -->
                                <form action="<?= url('joueur_supprimer') ?>" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce joueur ? Cette action est définitive.');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $joueur['id'] ?>">
                                    <button type="submit" class="supprimer" aria-label="Supprimer le joueur">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </body>
</html>
