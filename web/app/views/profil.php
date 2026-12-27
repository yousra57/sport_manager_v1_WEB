<section class="profil-container">
    <div class="retour">
        <i class="fa-solid fa-chevron-left"></i>
        <a href="<?= url('home') ?>" class="retour-link">retour à l'accueil</a>
    </div>
    <section class="profil-entete">
        <p class="discrep">Espace personnel</p>
        <h1>Mon profil</h1>
        <p class="chapo">Consultez vos informations de compte</p>
    </section>
    <section class="profil-section">
        <div class="profil-titer-descrip">
            <div>
                <h2 class="profil-infos-titre">Informations personnelles</h2>
                <p class="profil-infos-description">Modifiez vos informations personnelles puis enregistrez.</p>
            </div>
            <span class="profil-badge">
                <i class="fa-solid fa-user-tie"></i>
                Coach
            </span>
        </div>
        <?php if (!empty($erreurProfil)): ?>
            <p class="sport-auth-alert sport-auth-alert--error" role="alert"><?= e($erreurProfil) ?></p>
        <?php elseif (!empty($messageSucces)): ?>
            <p class="sport-auth-alert sport-auth-alert--success" role="status"><?= e($messageSucces) ?></p>
        <?php endif; ?>
        <form method="POST" action="<?= e(url('profil')) ?>" class="profil-infos-form" onsubmit="return confirm('Êtes-vous sûr de vouloir modifier vos informations ?');">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="action" value="modifier_profil">
            <div class="profil-infos">
                <label for="profil-nom">
                    <span>Nom</span>
                    <input type="text" id="profil-nom" name="nom" value="<?= e($nom ?? ($coach['nom'] ?? '')) ?>" maxlength="100" required>
                </label>
                <label for="profil-identifiant">
                    <span>Identifiant</span>
                    <input type="text" id="profil-identifiant" name="identifiant" value="<?= e($identifiant ?? ($coach['identifiant'] ?? '')) ?>" maxlength="50" required>
                </label>
            </div>
            <div class="profil-infos-actions">
                <button type="submit" class="profil-bouton-principal">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </section>
    <section class="profil-section">
        <h2 class="profil-stats-titre">Résumé du club ⚽</h2>
        <p class="profil-stats-description">Effectifs enregistrés dans Sport Manager.</p>
        <dl class="profil-stats">
            <div>
                <dt>Équipes</dt>
                <dd><?= e($nombreEquipes) ?></dd>
            </div>
            <div>
                <dt>Joueurs</dt>
                <dd><?= e($nombreJoueurs) ?></dd>
            </div>
            <div>
                <dt>Joueurs blessés</dt>
                <dd><?= e($nombreBlesses) ?></dd>
            </div>
        </dl>
    </section>
    <section class="profil-section">
        <h2 class="profil-action-titre">Actions du compte</h2>
        <p class="profil-action-description">Gérez votre session et votre compte.</p>
        <div class="profil-action-link logout">
            <div>
                <h3>Déconnexion</h3>
                <p>Fermer votre session sur cet appareil.</p>
            </div>
            <form method="POST" action="<?= e(url('deconnexion')) ?>">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button type="submit" class="profil-bouton">Se déconnecter</button>
            </form>
        </div>
        <div class="profil-action-link restart">
            <div>
                <h3>Réinitialiser les matchs</h3>
                <p>Supprimez les données des matchs pour repartir de zéro et recommencer une nouvelle list.</p>
            </div>
            <form method="POST" action="<?= e(url('listMatch')) ?>" onsubmit="return confirm('Supprimer tous vos matchs enregistrés ? Cette action est définitive.');">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action" value="reinitialiser">
                <button class="profil-bouton" type="submit">Réinitialiser</button>
            </form>
        </div>
        <div class="profil-action-link suppression">
            <div>
                <h3>Supprimer le compte</h3>
                <p>Si vous supprimez votre compte, il n'y a généralement pas de retour en arrière</p>
            </div>
            <form method="POST" action="<?= e(url('profil')) ?>" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement votre compte ainsi que toutes vos équipes, joueurs et matchs ? Cette action est irréversible.');">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action" value="supprimer_compte">
                <button class="profil-bouton" type="submit">Supprimer</button>
            </form>
        </div>
    </section>
</section>