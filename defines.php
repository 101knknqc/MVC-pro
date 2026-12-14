<?php
declare(strict_types=1);

/*
 * CinéGo — configuration
 * En local, crée config.local.php (ignoré par Git) avec tes identifiants WAMP.
 * Sur Plesk, configure les variables d'environnement correspondantes.
 */
$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) {
    require $localConfig;
}

define('SITE_NAME', 'CinéGo');
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('SITE_URL', ($https ? 'https' : 'http') . '://' . $host);
define('SITE_PATH', '');

define('DB_HOST', getenv('CINEGO_DB_HOST') ?: ($CINEGO_DB_HOST ?? '127.0.0.1'));
define('DB_NAME', getenv('CINEGO_DB_NAME') ?: ($CINEGO_DB_NAME ?? 'cinego'));
define('DB_USER', getenv('CINEGO_DB_USER') ?: ($CINEGO_DB_USER ?? 'root'));
define('DB_PASS', getenv('CINEGO_DB_PASS') ?: ($CINEGO_DB_PASS ?? ''));

define('PATH_CONTROLLERS', __DIR__ . '/controllers');
define('PATH_ADMINCONTROLLERS', __DIR__ . '/controllers/admin');
define('PATH_VIEWS', __DIR__ . '/views');
define('PATH_MODELS', __DIR__ . '/models');
define('PANEL_ADMIN', '/dashboard/');

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = $https;
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/', 'secure' => $secure,
        'httponly' => true, 'samesite' => 'Lax'
    ]);
    session_start();
}
