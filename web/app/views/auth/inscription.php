<section class="sport-auth">
    <aside class="sport-auth-visual">
        <div class="sport-auth-brand">Sp<i class="fa-solid fa-futbol"></i>rt<span>Manager<span></div>
        <p class="sport-auth-tagline">Toute votre équipe, <span>un seul espace.</span></p>
        <div class="sport-auth-collage" aria-hidden="true">
            <img src="/assets/images/fifa-saido.jpg" alt="">
            <img src="/assets/images/fifa-cr7.jpg" alt="">
            <img src="/assets/images/fifa-luka.jpg" alt="">
        </div>
    </aside>
    <div class="sport-auth-panel">
        <div class="sport-auth-content">
            <p class="sport-auth-title">Créer un compte Sport Manager</p>
            <?php if (!empty($erreur)): ?>
                <p class="sport-auth-alert sport-auth-alert--error" role="alert"><?= e($erreur) ?></p>
            <?php endif; ?>
            <form method="post" action="<?= e(url('inscription')) ?>" class="sport-auth-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <label for="name">Nom d'utilisateur</label>
                <input type="text" name="name" id="name" value="<?= e($nom ?? '') ?>" maxlength="100" autocomplete="name" required>
                <label for="identifiant">Identifiant</label>
                <input type="text" name="identifiant" id="identifiant" value="<?= e($identifiant ?? '') ?>" maxlength="50" autocomplete="username" required>
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                <label for="confirm_password">Confirmer mot de passe</label>
                <input type="password" name="confirm_password" id="confirm_password" minlength="8" maxlength="72" autocomplete="new-password" required>
                <div class="sport-auth-links">
                    <a href="<?= e(url('connexion')) ?>">Vous avez déjà un compte?</a>
                </div>
                <button type="submit">Inscription</button>
            </form>
        </div>
    </div>
</section>
