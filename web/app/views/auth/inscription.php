<section class="sport-auth">
    <aside class="sport-auth-visual">
        <div class="sport-auth-brand"><i class="fa-solid fa-futbol" aria-hidden="true"></i>Sport Manager</div>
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
            <form method="post" action="<?= url('home') ?>" class="sport-auth-form">
                <label for="name">Nom d'utilisateur</label>
                <input type="text" name="name" id="name">
                <label for="identifiant">Identifiant</label>
                <input type="text" name="identifiant" id="identifiant">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password">
                <label for="confirm_password">Confirmer mot de passe</label>
                <input type="password" name="confirm_password" id="confirm_password">
                <div class="sport-auth-links">
                    <a href="<?= url('connexion') ?>">Vous avez déjà un compte?</a>
                </div>
                <button type="submit">Inscription</button>
            </form>
        </div>
    </div>
</section>
