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
            <p class="sport-auth-title">Connexion à Sport Manager</p>
            <form method="post" action="<?= url('home') ?>" class="sport-auth-form">
                <label for="identifiant">Identifiant</label>
                <input type="text" name="identifiant" id="identifiant">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password">
                <div class="sport-auth-links">
                    <a href="<?= url('inscription') ?>">Vous n'avez pas de compte?</a>
                </div>
                <button type="submit">Connexion</button>
            </form>
        </div>
    </div>
</section>
