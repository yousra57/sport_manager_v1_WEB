<!-- Tableau d'affichage de toutes les équipes, avec un lien vers le détail de chaque équipe. -->
 
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des équipes</title>
</head>

<body>
    <div class="entete">
        <h1>Équipes</h1>
        <!-- Bouton d'ajout : redirige vers le formulaire d'ajout d'une équipe -->
        <a href="<?= url('equipe_ajouter') ?>" class="crud-ajout">
            <i class="fa-solid fa-users"></i>
            Équipe
        </a>
    </div>
    <!-- Tableau d'affichage de toutes les équipes -->
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Création</th>
                <th>Coach</th>
                <th class="num">Joueurs</th>
                <th class="action"><span class="sr-only">Modifier</span></th>
                <th class="action"><span class="sr-only">Activer ou désactiver</span></th>
            </tr>
        </thead>

        <tbody>

            <?php if ($equipes === []): ?>
                <tr>
                    <td colspan="6" class="vide">Aucune équipe enregistrée dans votre espace pour le moment.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($equipes as $equipe): ?>

                    <!-- La classe "inactive" grise la ligne quand l'équipe est désactivée -->
                    <tr class="<?= (int) $equipe['actif'] === 1 ? '' : 'inactive' ?>">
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

                        <!-- CRUD : bouton de modification de l'équipe -->
                        <td class="action">
                            <a href="<?= url('equipe_modifier', ['id' => $equipe['id']]) ?>" class="modifier" aria-label="Modifier l'équipe">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                        </td>

                        <!-- Interrupteur on/off : active ou désactive l'équipe (elle n'est jamais supprimée) -->
                        <td class="action">
                            <?php $active = (int) $equipe['actif'] === 1; ?>
                            <form action="<?= url('equipe_activer') ?>" method="POST"
                                <?php if ($active): ?>
                                onsubmit="return confirm('Désactiver cette équipe ? Elle restera visible mais grisée, et ne pourra plus jouer de match.');"
                                <?php endif; ?>>
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $equipe['id'] ?>">
                                <!-- role="switch" + aria-checked : les lecteurs d'écran annoncent un interrupteur -->
                                <button type="submit" class="switch <?= $active ? 'on' : '' ?>" role="switch"
                                        aria-checked="<?= $active ? 'true' : 'false' ?>"
                                        aria-label="<?= $active ? 'Désactiver' : 'Activer' ?> l'équipe">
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

