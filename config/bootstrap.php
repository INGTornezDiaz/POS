<?php
/**
 * Carga configuración y dependencias iniciales
 */

if (session_status() === PHP_SESSION_NONE) {
    $config = require __DIR__ . '/app.php';
    if (!empty($config['timezone'])) {
        date_default_timezone_set($config['timezone']);
    }
    session_name($config['session']['name'] ?? 'ATD_SESSION');
    session_start();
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

require_once APP_PATH . '/Models/User.php';
require_once APP_PATH . '/Models/Categoria.php';
require_once APP_PATH . '/Models/Proveedor.php';
require_once APP_PATH . '/Models/Producto.php';
require_once APP_PATH . '/Models/Venta.php';
