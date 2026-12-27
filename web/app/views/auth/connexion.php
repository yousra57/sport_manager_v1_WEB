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
            <p class="sport-auth-title">Connexion à Sport Manager</p>
            <?php if (!empty($erreur)): ?>
                <p class="sport-auth-alert sport-auth-alert--error" role="alert"><?= e($erreur) ?></p>
            <?php elseif (!empty($message)): ?>
                <p class="sport-auth-alert sport-auth-alert--success" role="status"><?= e($message) ?></p>
            <?php endif; ?>
            <form method="post" action="<?= e(url('connexion')) ?>" class="sport-auth-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <label for="identifiant">Identifiant</label>
                <input type="text" name="identifiant" id="identifiant" value="<?= e($identifiant ?? '') ?>" maxlength="50" autocomplete="username" required>
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" maxlength="72" autocomplete="current-password" required>
                <div class="sport-auth-links">
                    <a href="<?= e(url('inscription')) ?>">Vous n'avez pas de compte?</a>
                </div>
                <button type="submit">Connexion</button>
            </form>
        </div>
    </div>
</section>
