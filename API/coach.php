<?php

declare(strict_types=1);

header('Access-Control-Allow-Methods: GET, POST, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$cheminCoach = rtrim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if ($_SERVER['REQUEST_METHOD'] !== 'OPTIONS'
    && ($cheminCoach === '/api/coach' || str_starts_with($cheminCoach, '/api/coach/'))) {
    header('Cache-Control: no-store');
    try {
        require_once dirname(__DIR__) . '/backend/bootstrap.php';
        require_once dirname(__DIR__) . '/backend/models/AuthCoach.php';
        routeCoach($_SERVER['REQUEST_METHOD'], $cheminCoach);
    } catch (Throwable $erreur) {
        // Certaines exceptions de la base peuvent contenir des données saisies.
        error_log('API coach : ' . get_class($erreur) . ' (' . $erreur->getCode() . ')');
        erreurCoach(500, 'Erreur interne du serveur');
    }
}

function erreurCoach(int $code, string $message): never
{
    reponseJson($code, ['success' => false, 'message' => $message]);
    exit;
}

function jsonCoach(): array
{
    $corps = file_get_contents('php://input', false, null, 0, 8193);
    if ($corps === false || strlen($corps) > 8192) {
        erreurCoach(413, 'Corps de requête trop volumineux');
    }

    $donnees = json_decode($corps);
    if (!$donnees instanceof stdClass) {
        erreurCoach(400, 'Un objet JSON est attendu');
    }
    return (array) $donnees;
}

function routeCoach(string $methode, string $chemin): void
{
    $idEquipe = null;
    $methodes = match ($chemin) {
        '/api/coach/connexion', '/api/coach/inscription', '/api/coach/deconnexion' => ['POST'],
        '/api/coach/moi' => ['GET'],
        '/api/coach/equipes' => ['GET', 'POST'],
        default => [],
    };
    if (preg_match('#^/api/coach/equipes/([1-9][0-9]{0,9})$#D', $chemin, $captures)) {
        $idEquipe = (int) $captures[1];
        $methodes = ['GET', 'PATCH', 'DELETE'];
    }
    if ($methodes === []) {
        erreurCoach(404, 'Endpoint introuvable');
    }
    if (!in_array($methode, $methodes, true)) {
        header('Allow: ' . implode(', ', [...$methodes, 'OPTIONS']));
        erreurCoach(405, 'Méthode non autorisée');
    }

    if ($chemin === '/api/coach/connexion') {
        $entree = jsonCoach();
        $identifiant = $entree['identifiant'] ?? null;
        $motDePasse = $entree['mot_de_passe'] ?? null;
        if (!is_string($identifiant) || trim($identifiant) === '' || mb_strlen(trim($identifiant)) > 50
            || !is_string($motDePasse) || $motDePasse === '' || strlen($motDePasse) > 72
            || str_contains($motDePasse, "\0")) {
            erreurCoach(400, 'Identifiant et mot de passe valides requis');
        }
        if (!AuthCoach::compterTentative($_SERVER['REMOTE_ADDR'] ?? '')) {
            header('Retry-After: ' . (900 - time() % 900));
            erreurCoach(429, 'Trop de tentatives de connexion');
        }
        $session = AuthCoach::connecter(trim($identifiant), $motDePasse);
        if ($session === null) {
            erreurCoach(401, 'Identifiant ou mot de passe incorrect');
        }
        reponseJson(200, ['success' => true, 'data' => $session]);
    }

    if ($chemin === '/api/coach/inscription') {
        $entree = jsonCoach();
        $nom = $entree['nom'] ?? null;
        $identifiant = $entree['identifiant'] ?? null;
        $motDePasse = $entree['mot_de_passe'] ?? null;
        if (!is_string($nom) || trim($nom) === '' || mb_strlen(trim($nom)) > 100
            || !is_string($identifiant) || trim($identifiant) === '' || mb_strlen(trim($identifiant)) > 50
            || !is_string($motDePasse) || strlen($motDePasse) < 6 || strlen($motDePasse) > 72
            || str_contains($motDePasse, "\0")) {
            erreurCoach(400, 'Nom, identifiant et mot de passe (6 caractères minimum) requis');
        }
        if (!AuthCoach::compterTentative($_SERVER['REMOTE_ADDR'] ?? '')) {
            header('Retry-After: ' . (900 - time() % 900));
            erreurCoach(429, 'Trop de tentatives');
        }
        $session = AuthCoach::inscrire(trim($nom), trim($identifiant), $motDePasse);
        if ($session === null) {
            erreurCoach(409, 'Cet identifiant est déjà utilisé');
        }
        reponseJson(201, ['success' => true, 'data' => $session]);
    }

    $autorisation = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/^Bearer ([a-f0-9]{64})$/iD', $autorisation, $captures)
        || ($coach = AuthCoach::parJeton($captures[1])) === null) {
        header('WWW-Authenticate: Bearer');
        erreurCoach(401, 'Session absente, invalide ou expirée');
    }
    if ($chemin === '/api/coach/deconnexion') {
        AuthCoach::deconnecter($captures[1]);
        http_response_code(204);
        exit;
    }
    if ($chemin === '/api/coach/moi') {
        reponseJson(200, ['success' => true, 'data' => $coach]);
    }

    $coachId = (int) $coach['id_coach'];
    $pdo = Database::pdo();
    if ($idEquipe === null && $methode === 'GET') {
        $requete = $pdo->prepare('SELECT * FROM equipe WHERE id_coach = ? ORDER BY nom_equipe, id_equipe');
        $requete->execute([$coachId]);
        reponseJson(200, ['success' => true, 'data' => $requete->fetchAll()]);
    }
    if ($methode === 'DELETE') {
        $requete = $pdo->prepare('DELETE FROM equipe WHERE id_equipe = ? AND id_coach = ?');
        try {
            $requete->execute([$idEquipe, $coachId]);
        } catch (PDOException $erreur) {
            if ((int) ($erreur->errorInfo[1] ?? 0) === 1451) {
                erreurCoach(409, 'Cette équipe est liée à des affectations ou à des matchs');
            }
            throw $erreur;
        }
        if ($requete->rowCount() === 0) {
            erreurCoach(404, 'Équipe introuvable');
        }
        http_response_code(204);
        exit;
    }
    if ($methode === 'POST') {
        $champs = champsEquipeCoach(jsonCoach(), true);
        $requete = $pdo->prepare(
            'INSERT INTO equipe (nom_equipe, date_creation, couleur, couleur_secondaire, id_coach)
             VALUES (?, ?, ?, ?, ?)'
        );
        $requete->execute([
            $champs['nom_equipe'], $champs['date_creation'],
            $champs['couleur'] ?? null, $champs['couleur_secondaire'] ?? null, $coachId,
        ]);
        $idEquipe = (int) $pdo->lastInsertId();
    }
    if ($methode === 'PATCH') {
        $champs = champsEquipeCoach(jsonCoach(), false);
        $affectations = array_map(fn (string $champ): string => $champ . ' = ?', array_keys($champs));
        $requete = $pdo->prepare(
            'UPDATE equipe SET ' . implode(', ', $affectations) . ' WHERE id_equipe = ? AND id_coach = ?'
        );
        $requete->execute([...array_values($champs), $idEquipe, $coachId]);
    }

    $requete = $pdo->prepare('SELECT * FROM equipe WHERE id_equipe = ? AND id_coach = ?');
    $requete->execute([$idEquipe, $coachId]);
    $equipe = $requete->fetch();
    if ($equipe === false) {
        erreurCoach(404, 'Équipe introuvable');
    }
    $equipe['joueurs'] = Joueur::byEquipe($idEquipe);
    reponseJson($methode === 'POST' ? 201 : 200, ['success' => true, 'data' => $equipe]);
}

function champsEquipeCoach(array $champs, bool $creation): array
{
    $champsAutorises = ['nom_equipe', 'date_creation', 'couleur', 'couleur_secondaire'];
    if ($champs === [] || array_diff(array_keys($champs), $champsAutorises)) {
        erreurCoach(400, 'Champs attendus : nom_equipe, date_creation, couleur, couleur_secondaire');
    }
    if ($creation && !isset($champs['nom_equipe'], $champs['date_creation'])) {
        erreurCoach(400, 'Nom et date de création obligatoires');
    }
    foreach ($champs as $champ => $valeur) {
        switch ($champ) {
            case 'nom_equipe':
                if (!is_string($valeur) || trim($valeur) === '' || mb_strlen(trim($valeur)) > 100) {
                    erreurCoach(400, 'Nom d’équipe invalide');
                }
                $champs[$champ] = trim($valeur);
                break;
            case 'date_creation':
                if (!is_string($valeur) || !preg_match('/^([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})$/D', $valeur, $date)
                    || !checkdate((int) $date[2], (int) $date[3], (int) $date[1])) {
                    erreurCoach(400, 'Date de création invalide (AAAA-MM-JJ)');
                }
                break;
            case 'couleur':
            case 'couleur_secondaire':
                if ($valeur !== null && (!is_string($valeur) || !preg_match('/^#[0-9a-f]{6}$/iD', $valeur))) {
                    erreurCoach(400, 'Couleur invalide (format #RRGGBB ou null)');
                }
                break;
        }
    }
    return $champs;
}

