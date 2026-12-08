<?php
// Formulaire commun : ajout ($joueur vaut null) et modification.
$modification = $joueur !== null;
?>
<p class="retour"><a href="<?= url('joueurs') ?>">← Tous les joueurs</a></p>
<h1><?= e($titre) ?></h1>

<form method="POST" class="joueur-form">
    <label>Prénom
        <input type="text" name="prenom" maxlength="100" required value="<?= e($joueur['prenom'] ?? '') ?>">
    </label>
    <label>Nom
        <input type="text" name="nom" maxlength="100" required value="<?= e($joueur['nom'] ?? '') ?>">
    </label>
    <label>Âge
        <input type="number" name="age" min="15" max="50" value="<?= e($joueur['age'] ?? '') ?>">
    </label>
    <label>Numéro
        <input type="number" name="numero" min="1" max="99" value="<?= e($joueur['numero'] ?? '') ?>">
    </label>
    <label>Poste
        <select name="id_post" required>
            <option value="">Choisir un poste</option>
            <?php foreach ($postes as $poste): ?>
                <option value="<?= (int) $poste['id_post'] ?>" <?= ($joueur['id_post'] ?? null) == $poste['id_post'] ? 'selected' : '' ?>>
                    <?= e($poste['nom_post']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Équipe
        <select name="id_equipe">
            <option value="">Sans équipe</option>
            <?php foreach ($equipes as $equipe): ?>
                <option value="<?= (int) $equipe['id'] ?>" <?= ($joueur['equipe_id'] ?? null) == $equipe['id'] ? 'selected' : '' ?>>
                    <?= e($equipe['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <?php foreach (['vitesse' => 'Vitesse', 'endurance' => 'Endurance', 'technique' => 'Technique', 'force_physique' => 'Force'] as $champ => $libelle): ?>
        <label><?= $libelle ?> (0 à 100)
            <input type="number" name="<?= $champ ?>" min="0" max="100" required value="<?= e($joueur[$champ] ?? 50) ?>">
        </label>
    <?php endforeach; ?>

    <div class="joueur-form-actions">
        <a href="<?= url('joueurs') ?>">Annuler</a>
        <button type="submit" class="crud-ajout"><?= $modification ? 'Enregistrer' : 'Ajouter' ?></button>
    </div>
</form>