<!-- Tableau d'affichage de toutes les équipes, avec un lien vers le détail de chaque équipe. -->
 
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des équipes</title>
</head>

<body>
    <!-- Tableau d'affichage de toutes les équipes -->
    <div class="entete">
        <h1>Équipes</h1>
        <button type="submit" class="crud-ajout">
            <i class="fa-solid fa-users"></i>
            Équipe
        </button>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Création</th>
                <th>Coach</th>
                <th class="num">Joueurs</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($equipes as $equipe):?>

                <tr>
                    <td>
                        <a href="<?php echo url('equipe', ['id' => $equipe['id']]); ?>">
                            <?php echo e($equipe['nom']); ?>
                        </a>
                    </td>

                    <td>
                        <?php echo e($equipe['date_creation']); ?>
                    </td>

                    <td>
                        <?php echo e($equipe['coach_nom']); ?>
                    </td>

                    <td class="num">
                        <?php echo (int) $equipe['nb_joueurs']; ?>
                    </td>
                    <td>
                        <form action="/joueurs/supprimer.php" method="POST" class="form-supprimer">
                            <input type="hidden" name="id" value="<?= (int) $equipe['id'] ?>">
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

