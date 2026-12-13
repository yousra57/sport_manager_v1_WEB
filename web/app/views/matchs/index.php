<section class="match-container">
    <section class="match-head">
        <p class="eyebrow">
            <i class="fa-solid fa-futbol"></i>
            Saison
        </p>
        <h1>Mes matchs</h1>
        <p class="match-intro">Retrouve les résultats du club et lance une simulation entre deux équipes.</p>
    </section>
    <section class="match-stats">
        <article class="match-stat">
            <span class="match-stat-icon total">
                <i class="fa-solid fa-list-check"></i>
            </span>
            <div>
                <p class="match-stat-valeu"><?= e($nombreMatchs) ?></p>
                <p class="match-stat-title">Matchs joués</p>
            </div>
        </article>
        <article class="match-stat">
            <span class="match-stat-icon win">
                <i class="fa-solid fa-trophy"></i>
            </span>
            <div>
                <p class="match-stat-valeu"><?= e($nombreMatchsGagne) ?></p>
                <p class="match-stat-title">Victoires</p>
            </div>
        </article>
        <article class="match-stat">
            <span class="match-stat-icon defeat">
                <i class="fa-solid fa-arrow-trend-down"></i>
            </span>
            <div>
                <p class="match-stat-valeu"><?= e($nombreMatchsPerdu) ?></p>
                <p class="match-stat-title">Défaites</p>
            </div>
        </article>
        <article class="match-stat">
            <span class="match-stat-icon null">
                <i class="fa-solid fa-handshake"></i>
            </span>
            <div>
                <p class="match-stat-valeu"><?= e($nombreMatchsNuls) ?></p>
                <p class="match-stat-title">Matchs nuls</p>
            </div>
        </article>
    </section>
    <section class="match-panel simulator-panel" id="simuler-match">
        <div class="match-panel-head">
            <span class="match-panel-icon">
                <i class="fa-solid fa-dice animate__animated animate__jello"></i>
            </span>
            <div>
                <h2>Simuler un match</h2>
                <p>Choisis les deux équipes pour générer un résultat aléatoire.</p>
            </div>
        </div>
        <?php if (!empty($erreurSimulation)): ?>
            <p class="sport-auth-alert sport-auth-alert--error" role="alert"><?= e($erreurSimulation) ?></p>
        <?php endif; ?>
        <?php if (count($listDesEquipe) < 2): ?>
            <p class="match-empty">Il faut au moins 2 de vos équipes (avec au moins 7 joueurs dont 1 gardien chacune) pour simuler un match.</p>
        <?php endif; ?>
        <form action="" method="POST" class="match-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="type_simulation" value="interne">
            <!-- <div> -->
                <label for="equipe_domicile">
                    Équipe à domicile
                    <select name="equipe_domicile" id="equipe_domicile" <?= count($listDesEquipe) < 2 ? 'disabled' : '' ?>>
                        <option value="">Sélectionner une équipe domc</option>
                        <?php foreach($listDesEquipe as $equipe): ?>
                            <option value="<?= e($equipe['id_equipe']) ?>"><?= e($equipe['nom_equipe']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <!-- </div> -->
            <span class="match-versus">VS</span>
            <!-- <div> -->
                <label for="equipe_exterieure">
                    Équipe à l’extérieur
                    <select name="equipe_exterieure" id="equipe_exterieure" <?= count($listDesEquipe) < 2 ? 'disabled' : '' ?>>
                        <option value="">Sélectionner une équipe extr</option>
                        <?php foreach($listDesEquipe as $equipe): ?>
                            <option value="<?= e($equipe['id_equipe']) ?>"><?= e($equipe['nom_equipe']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <!-- </div> -->
            <button type="submit" class="match-submit" <?= count($listDesEquipe) < 2 ? 'disabled' : '' ?>>
                <i class="fa-solid fa-play"></i>
                Lancer la simulation
            </button>
        </form>
        <?php if (isset($matchSimulature)): ?>
            <div class="match-result animate__animated animate__bounce">
                <span class="match-result-team"><?= e($matchSimulature['equipe_domicile']) ?></span>
                <strong class="match-result-score">
                    <?= e($matchSimulature['score_dom']) ?>
                    –
                    <?= e($matchSimulature['score_ext']) ?>
                </strong>
                <span class="match-result-team"><?= e($matchSimulature['equipe_exterieure']) ?></span>
            </div>
            <div class="match-injuries" aria-live="polite">
                <strong>Blessés de l'équipe à domicile :</strong>
                <?php if ($matchSimulature['blesses'] === []): ?>
                    <p>Aucun joueur blessé pendant ce match.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($matchSimulature['blesses'] as $joueur): ?>
                            <li><?= e($joueur['prenom'] . ' ' . $joueur['nom']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
    <?php $interCoachDesactive = count($mesEquipesValides) < 1 || count($equipesAutresCoachs) < 1; ?>
    <section class="match-panel simulator-panel simulator-panel--inter" id="simuler-match-autre-coach">
        <div class="match-panel-head">
            <span class="match-panel-icon inter">
                <i class="fa-solid fa-earth-europe"></i>
            </span>
            <div>
                <h2>Simuler un match contre un autre coach</h2>
                <p>Affronte les autre</p>
            </div>
        </div>
        <?php if (!empty($erreurSimulationExterne)): ?>
            <p class="sport-auth-alert sport-auth-alert--error" role="alert"><?= e($erreurSimulationExterne) ?></p>
        <?php endif; ?>
        <?php if (count($mesEquipesValides) < 1): ?>
            <p class="match-empty">Vous devez avoir au moins 1 équipe avec au moins 7 joueurs non blessés (dont 1 gardien non blessé) pour lancer un match contre un autre coach.</p>
        <?php endif; ?>
        <?php if (count($equipesAutresCoachs) < 1): ?>
            <p class="match-empty">Aucune équipe d'un autre coach n'est disponible (au moins 7 joueurs non blessés dont 1 gardien non blessé).</p>
        <?php endif; ?>
        <form action="#simuler-match-autre-coach" method="POST" class="match-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="type_simulation" value="externe">
            <label for="equipe_domicile_inter">
                Mon équipe (domicile)
                <select name="equipe_domicile_inter" id="equipe_domicile_inter" <?= $interCoachDesactive ? 'disabled' : '' ?>>
                    <option value="">Sélectionner mon équipe</option>
                    <?php foreach ($mesEquipesValides as $equipe): ?>
                        <option value="<?= e($equipe['id_equipe']) ?>">
                            <?= e($equipe['nom_equipe'] . ' (' . $equipe['nb_joueurs_valides'] . ' joueurs valides)') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <span class="match-versus">VS</span>
            <label for="equipe_exterieure_inter">
                Équipe d’un autre coach (extérieur)
                <select name="equipe_exterieure_inter" id="equipe_exterieure_inter" <?= $interCoachDesactive ? 'disabled' : '' ?>>
                    <option value="">Sélectionner une équipe adverse</option>
                    <?php foreach ($equipesAutresCoachs as $equipe): ?>
                        <option value="<?= e($equipe['id_equipe']) ?>">
                            <?= e($equipe['nom_equipe'] . ' — ' . ($equipe['coach_nom'] ?? 'Autre coach') . ' (' . $equipe['nb_joueurs_valides'] . ' joueurs valides)') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit" class="match-submit" <?= $interCoachDesactive ? 'disabled' : '' ?>>
                <i class="fa-solid fa-play"></i>
                Lancer la simulation
            </button>
        </form>
        <?php if (isset($matchSimulatureExterne)): ?>
            <div class="match-result animate__animated animate__bounce">
                <span class="match-result-team"><?= e($matchSimulatureExterne['equipe_domicile']) ?></span>
                <strong class="match-result-score">
                    <?= e($matchSimulatureExterne['score_dom']) ?>
                    –
                    <?= e($matchSimulatureExterne['score_ext']) ?>
                </strong>
                <span class="match-result-team">
                    <?= e($matchSimulatureExterne['equipe_exterieure']) ?>
                    <?php if (!empty($matchSimulatureExterne['coach_exterieur'])): ?>
                        <small class="match-coach-tag">(<?= e($matchSimulatureExterne['coach_exterieur']) ?>)</small>
                    <?php endif; ?>
                </span>
            </div>
            <div class="match-injuries" aria-live="polite">
                <strong>Blessés de l'équipe à domicile :</strong>
                <?php if ($matchSimulatureExterne['blesses'] === []): ?>
                    <p>Aucun joueur blessé pendant ce match.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($matchSimulatureExterne['blesses'] as $joueur): ?>
                            <li><?= e($joueur['prenom'] . ' ' . $joueur['nom']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
    <section class="match-panel">
        <div class="match-panel-head">
            
            <span class="match-panel-icon history">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </span>
            <div>
                <h2>Derniers matchs joués</h2>
                <p>Les 8 résultats les plus récents.</p>
            </div>
            <div class="match-panel-head-button">
                <a href="<?= e(url('listMatch')) ?>">Voir tout</a>
                <i class="fa-solid fa-arrow-right-long"></i>
            </div>
        </div>
        <div class="match-list">
            <?php if ($derniersMatchs === []): ?>
                <p class="match-empty">Aucun match joué pour le moment.</p>
            <?php else: ?>
                <?php foreach ($derniersMatchs as $match): ?>
                    <article class="match-row">
                        <div class="match-team">
                            <span><?= e($match['equipe_domicile']) ?></span>
                            <span><?= e($match['score_dom']) ?> - <?= e($match['score_ext']) ?></span>
                            <span>
                                <?= e($match['equipe_exterieure']) ?>
                                <?php if (!empty($match['coach_exterieur']) && (int) ($match['ext_coach_id'] ?? 0) !== (int) ($match['dom_coach_id'] ?? 0)): ?>
                                    <small class="match-coach-tag">(<?= e($match['coach_exterieur']) ?>)</small>
                                <?php endif; ?>
                            </span>
                        </div>
                        <time datetime="#"><?= e($match['date_match']) ?></time>
                        <?php if ($match['score_dom'] > $match['score_ext']): ?>
                            <span class="match-badge win">Victoire</span>
                        <?php elseif ($match['score_dom'] < $match['score_ext']): ?>
                            <span class="match-badge losse">Défaite</span>
                        <?php else: ?>
                            <span class="match-badge tie">Match nul</span>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
</section>
