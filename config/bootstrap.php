<?php
/**
 * Carga configuración y dependencias iniciales
 */

if (session_status() === PHP_SESSION_NONE) {
    $config = require __DIR__ . '/app.php';
    if (!empty($config['timezone'])) {
        date_default_timezone_set($config['timezone']);
    }
    // Sesión más segura
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => (int)($config['session']['lifetime'] ?? 7200),
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name($config['session']['name'] ?? 'ATD_SESSION');
    session_start();

    // Expiración por inactividad
    $lifetime = (int)($config['session']['lifetime'] ?? 7200);
    $now = time();
    if (!empty($_SESSION['last_activity']) && ($now - (int)$_SESSION['last_activity']) > $lifetime) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', $params['secure'] ?? false, $params['httponly'] ?? true);
        }
        session_destroy();
        session_start();
    }
    $_SESSION['last_activity'] = $now;
}

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');

$dbConfig = require __DIR__ . '/database.php';
$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    $dbConfig['host'],
    $dbConfig['database'],
    $dbConfig['charset']
);
$pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], $dbConfig['options'] ?? []);

$appConfig = require __DIR__ . '/app.php';
define('BASE_URL', $appConfig['base_url'] ?? '');

// =========================
// Helpers de seguridad (CSRF)
// =========================
function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    $t = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
    return '<input type="hidden" name="_csrf" value="' . $t . '">';
}

function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }
    $sent = (string) ($_POST['_csrf'] ?? '');
    $sess = (string) ($_SESSION['_csrf_token'] ?? '');
    if ($sent === '' || $sess === '' || !hash_equals($sess, $sent)) {
        http_response_code(419);
        echo '<h1>419 - CSRF inválido</h1><p>Recarga la página e intenta de nuevo.</p>';
        exit;
    }
}

require_once APP_PATH . '/Models/User.php';
require_once APP_PATH . '/Models/Categoria.php';
require_once APP_PATH . '/Models/Proveedor.php';
require_once APP_PATH . '/Models/Producto.php';
require_once APP_PATH . '/Models/Venta.php';
require_once APP_PATH . '/Models/LogActividad.php';
