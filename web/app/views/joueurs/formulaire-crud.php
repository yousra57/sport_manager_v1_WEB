<?php
// Formulaire commun : ajout ($joueur vaut null) et modification
// Variables reçues du contrôleur : $titre, $modification, $joueur, $postes, $equipes, $erreurs
$modification = $modification ?? false;   // sécurité : valeur par défaut si la variable n'existe pas
$erreurs = $erreurs ?? [];
?>
<p class="retour">
    <a href="<?= url('joueurs') ?>">← Retour</a>
</p>
<h1><?= e($titre) ?></h1>

<?php if ($erreurs !== []): ?>
    <!-- Encadré rouge qui liste les erreurs, seulement s'il y en a -->
    <ul class="form-erreurs">
        <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<!-- method="POST" : les données sont envoyées à la même page, le contrôleur les traite -->
<form method="POST" class="joueur-form">
    <label>Prénom
    <!-- e() protège l'affichage. "?? ''" = champ vide si $joueur est null (mode ajout) -->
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
            <!-- "selected" est ajouté sur le poste actuel du joueur (mode modification) -->
                <option value="<?= (int) $poste['id_post'] ?>" <?= ($joueur['id_post'] ?? null) == $poste['id_post'] ? 'selected' : '' ?>>
                    <?= e($poste['nom_post']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Équipe
        <select name="id_equipe">
        <!-- value vide = pas d'équipe (le contrôleur le transforme en null) -->
            <option value="">Sans équipe</option>
            <?php foreach ($equipes as $equipe): ?>
                <option value="<?= (int) $equipe['id'] ?>" <?= ($joueur['equipe_id'] ?? null) == $equipe['id'] ? 'selected' : '' ?>>
                    <?= e($equipe['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <!-- Les 4 caractéristiques : une seule boucle au lieu de 4 blocs identiques. Clé = nom du champ en base, valeur = texte affiché -->
    <?php foreach (['vitesse' => 'Vitesse', 'endurance' => 'Endurance', 'technique' => 'Technique', 'force_physique' => 'Force'] as $champ => $libelle): ?>
        <label><?= $libelle ?> (0 à 100)
        <!-- 50 par défaut quand on ajoute un joueur -->
            <input type="number" name="<?= $champ ?>" min="0" max="100" required value="<?= e($joueur[$champ] ?? 50) ?>">
        </label>
    <?php endforeach; ?>

    <div class="joueur-form-actions">
        <a href="<?= url('joueurs') ?>">Annuler</a>
        <!-- Le texte du bouton change selon le mode -->
        <button type="submit" class="crud-ajout"><?= $modification ? 'Enregistrer' : 'Ajouter' ?></button>
    </div>
</form>