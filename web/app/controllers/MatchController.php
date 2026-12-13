<?php
class MatchController
{
    public function liste(): void
    {
        $coachId = (int) exigerConnexion()['id_coach'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (verifierCsrf($_POST['csrf_token'] ?? null)) {
                $action = $_POST['action'] ?? '';
                if ($action === 'reinitialiser') {
                    Matchs::reinitialiserMatchs($coachId);
                } elseif ($action === 'supprimer_selection') {
                    $ids = $_POST['matchs'] ?? [];
                    Matchs::supprimerMatchsSelectionnes(is_array($ids) ? $ids : [], $coachId);
                }
            }

            rediriger(url('listMatch'));
        }

        render('matchs/listMatchs', [
            'titre' => 'Liste des matchs',
            'matchs' => Matchs::tousLesMatchs($coachId),
        ]);
    }

    public function index(): void
    {
        $coachId = (int) exigerConnexion()['id_coach'];
        $matchSimulature = null;
        $erreurSimulation = null;
        $matchSimulatureExterne = null;
        $erreurSimulationExterne = null;

        // on récupère uniquement les équipes du coach connecté avec 7 joueurs minimum dont 1 gardien
        $listDesEquipe = array_values(array_filter(
            Equipe::all($coachId),
            static fn(array $equipe): bool =>
                (int) ($equipe['nb_joueurs'] ?? 0) >= 7
                && (int) ($equipe['nb_gardiens'] ?? 0) >= 1
        ));
        $equipesAutorisees = [];
        foreach ($listDesEquipe as $equipe) {
            $equipesAutorisees[(int) $equipe['id_equipe']] = $equipe['nom_equipe'];
        }

        // équipes éligibles pour la simulation inter-coach (7+ joueurs non blessés dont 1 gardien non blessé)
        $mesEquipesValides = Equipe::eligiblesPourCoach($coachId);
        $mesEquipesValidesMap = [];
        foreach ($mesEquipesValides as $equipe) {
            $mesEquipesValidesMap[(int) $equipe['id_equipe']] = $equipe['nom_equipe'];
        }

        $equipesAutresCoachs = Equipe::autresCoachsEligibles($coachId);
        $equipesAutresCoachsMap = [];
        foreach ($equipesAutresCoachs as $equipe) {
            $equipesAutresCoachsMap[(int) $equipe['id_equipe']] = [
                'nom_equipe' => $equipe['nom_equipe'],
                'coach_nom' => $equipe['coach_nom'] ?? '',
            ];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $typeSimulation = $_POST['type_simulation'] ?? 'interne';

            if ($typeSimulation === 'externe') {
                $idDomicile = (int) ($_POST['equipe_domicile_inter'] ?? 0);
                $idExterieur = (int) ($_POST['equipe_exterieure_inter'] ?? 0);

                if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
                    http_response_code(400);
                    $erreurSimulationExterne = 'La session du formulaire a expiré. Veuillez réessayer.';
                } elseif (!isset($mesEquipesValidesMap[$idDomicile]) || !isset($equipesAutresCoachsMap[$idExterieur])) {
                    http_response_code(400);
                    $erreurSimulationExterne = 'Veuillez sélectionner une de vos équipes et une équipe d’un autre coach valides (au moins 7 joueurs non blessés dont 1 gardien non blessé chacune).';
                } else {
                    try {
                        $matchSimulatureExterne = Matchs::matchSimulInterCoach($idDomicile, $idExterieur, $coachId);
                        $matchSimulatureExterne['equipe_domicile'] = $mesEquipesValidesMap[$idDomicile];
                        $matchSimulatureExterne['equipe_exterieure'] = $equipesAutresCoachsMap[$idExterieur]['nom_equipe'];
                        $matchSimulatureExterne['coach_exterieur'] = $equipesAutresCoachsMap[$idExterieur]['coach_nom'];
                        $mesEquipesValides = Equipe::eligiblesPourCoach($coachId);
                    } catch (InvalidArgumentException $e) {
                        http_response_code(400);
                        $erreurSimulationExterne = $e->getMessage();
                    }
                }
            } else {
                $idDomicile = (int) ($_POST['equipe_domicile'] ?? 0);
                $idExterieur = (int) ($_POST['equipe_exterieure'] ?? 0);

                if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
                    http_response_code(400);
                    $erreurSimulation = 'La session du formulaire a expiré. Veuillez réessayer.';
                } elseif (!isset($equipesAutorisees[$idDomicile], $equipesAutorisees[$idExterieur])) {
                    http_response_code(400);
                    $erreurSimulation = 'Veuillez sélectionner deux de vos équipes valides (au moins 7 joueurs dont 1 gardien chacune).';
                } elseif ($idDomicile === $idExterieur) {
                    http_response_code(400);
                    $erreurSimulation = 'Veuillez choisir deux équipes différentes.';
                } else {
                    $matchSimulature = Matchs::matchSimul($idDomicile, $idExterieur, $coachId);
                    $matchSimulature['equipe_domicile'] = $equipesAutorisees[$idDomicile];
                    $matchSimulature['equipe_exterieure'] = $equipesAutorisees[$idExterieur];
                    $mesEquipesValides = Equipe::eligiblesPourCoach($coachId);
                }
            }
        }

        render('matchs/index', [
            'titre' => 'matchs',
            'nombreMatchs' => Matchs::countMatch($coachId),
            'nombreMatchsNuls' => Matchs::matchNuls($coachId),
            'nombreMatchsGagne' => Matchs::matchGagne($coachId),
            'nombreMatchsPerdu' => Matchs::matchPerdu($coachId),
            'derniersMatchs' => Matchs::latestMatchs($coachId),
            'listDesEquipe' => $listDesEquipe,
            'matchSimulature' => $matchSimulature,
            'erreurSimulation' => $erreurSimulation,
            'mesEquipesValides' => $mesEquipesValides,
            'equipesAutresCoachs' => $equipesAutresCoachs,
            'matchSimulatureExterne' => $matchSimulatureExterne,
            'erreurSimulationExterne' => $erreurSimulationExterne,
        ]);
    }
}
