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
        <button type="submit" class="crud-ajout">
            <i class="fa-solid fa-circle-user"></i>
            Joueur
        </button>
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
                </tr>
            </thead>

            <tbody>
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
                        <td>
             <!---------- CRUD : Button de modification du joueur -------------------->
                        <form action="/joueurs/modifier.php" method="GET" class="form-modifier">
                            <input type="hidden" name="id" value="<?= (int) $joueur['id'] ?>">
                            <button type="submit" class="modifier" aria-label="Modifier le joueur">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                        </form>
                <!---------- CRUD : Button de suppression du joueur -------------------->
                        <form action="/joueurs/supprimer.php" method="POST" class="form-supprimer">
                            <input type="hidden" name="id" value="<?= (int) $joueur['id'] ?>">
                            <button type="submit" class="supprimer" aria-label="Supprimer le joueur">
                            <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </body>
</html>
