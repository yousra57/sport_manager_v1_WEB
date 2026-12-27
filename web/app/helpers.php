<?php

/** Échappe une valeur avant de l'afficher (protection XSS). */
function e(mixed $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

/** Construit une URL du site : url('equipe', ['id' => 3]) => index.php?p=equipe&id=3 */
function url(string $page, array $params = []): string
{
    return 'index.php?' . http_build_query(['p' => $page] + $params);
}

function argent(int|float $montant): string
{
    return number_format($montant, 0, ',', ' ') . ' €';
}

/**
 * Affiche une vue dans le layout commun.
 * $vue : chemin relatif dans app/views (ex: 'equipes/index')
 * $donnees : variables rendues disponibles dans la vue
 */
function render(string $vue, array $donnees = []): void
{
    extract($donnees);

    ob_start();
    require WEB_PATH . '/app/views/' . $vue . '.php';
    $contenu = ob_get_clean();

    require WEB_PATH . '/app/views/layout.php';
}

function notFound(string $message = 'Page introuvable.'): void
{
    http_response_code(404);
    render('404', ['titre' => 'Introuvable', 'message' => $message]);
}

function rediriger(string $destination): never
{
    header('Location: ' . $destination);
    exit;
}

/** Renvoie un jeton CSRF lié à la session courante. */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/** Vérifie le jeton CSRF envoyé par un formulaire POST. */
function verifierCsrf(mixed $jeton): bool
{
    return is_string($jeton)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $jeton);
}

/** Retourne le coach actuellement connecté via AuthCoach, ou null si absent/expiré. */
function coachConnecte(): ?array
{
    static $cacheJeton = null;
    static $cacheCoach = null;

    $jeton = $_SESSION['auth_coach_jeton'] ?? null;
    if (!is_string($jeton) || !preg_match('/^[a-f0-9]{64}$/iD', $jeton)) {
        unset($_SESSION['auth_coach_jeton']);
        $cacheJeton = null;
        $cacheCoach = null;
        return null;
    }

    if ($cacheJeton === $jeton && $cacheCoach !== null) {
        return $cacheCoach;
    }

    $coach = AuthCoach::parJeton($jeton);
    if ($coach === null) {
        unset($_SESSION['auth_coach_jeton']);
        $cacheJeton = null;
        $cacheCoach = null;
        return null;
    }

    $cacheJeton = $jeton;
    $cacheCoach = $coach;
    return $coach;
}

/** Enregistre le jeton AuthCoach dans la session web. */
function ouvrirSessionCoach(string $jeton): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
    $_SESSION['auth_coach_jeton'] = $jeton;
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/** Révoque le jeton AuthCoach et détruit la session web. */
function fermerSessionCoach(): void
{
    $jeton = $_SESSION['auth_coach_jeton'] ?? null;
    if (is_string($jeton) && preg_match('/^[a-f0-9]{64}$/iD', $jeton)) {
        AuthCoach::deconnecter($jeton);
    }

    $_SESSION = [];

    if (session_status() === PHP_SESSION_ACTIVE) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 3600,
                'path' => $params['path'] ?: '/',
                'domain' => $params['domain'] ?? '',
                'secure' => (bool) ($params['secure'] ?? false),
                'httponly' => (bool) ($params['httponly'] ?? true),
                'samesite' => $params['samesite'] ?? 'Lax',
            ]
        );
        session_destroy();
    }
}

/** Redirige vers la connexion si aucun coach n'est connecté. */
function exigerConnexion(): array
{
    $coach = coachConnecte();
    if ($coach === null) {
        rediriger(url('connexion'));
    }

    return $coach;
}
