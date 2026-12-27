<?php
// Chargement du backend partagé, puis des éléments propres au site web.

define('WEB_PATH', dirname(__DIR__));

if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    $estHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? null) === '443');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $estHttps,
    ]);
    ini_set('session.use_strict_mode', '1');
    session_start();
}

require_once dirname(__DIR__, 2) . '/backend/bootstrap.php';
require_once __DIR__ . '/helpers.php';

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/EquipeController.php';
require_once __DIR__ . '/controllers/JoueurController.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/ProfilController.php';
require_once __DIR__ . '/controllers/MatchController.php';
