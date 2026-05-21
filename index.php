<?php
/**
 * Front controller - Punto de Venta ATD
 * Todas las peticiones pasan por aquí.
 */

require __DIR__ . '/config/bootstrap.php';

require_once APP_PATH . '/Controllers/HomeController.php';
require_once APP_PATH . '/Controllers/AuthController.php';
require_once APP_PATH . '/Controllers/CategoriaController.php';
require_once APP_PATH . '/Controllers/ProveedorController.php';
require_once APP_PATH . '/Controllers/ProductoController.php';
require_once APP_PATH . '/Controllers/EmpleadoController.php';
require_once APP_PATH . '/Controllers/VentaController.php';

$url = trim($_GET['url'] ?? '', '/');
$method = $_SERVER['REQUEST_METHOD'];
$segments = array_filter(explode('/', $url));
$module = $segments[0] ?? '';
$action = $segments[1] ?? 'index';
$id = isset($segments[2]) ? (int) $segments[2] : null;

function requiereRol(string $rol): void
{
    if (empty($_SESSION['usuario_id'])) {
        header('Location: ' . BASE_URL . '/', true, 302);
        exit;
    }
    if (($_SESSION['usuario_rol'] ?? '') !== $rol) {
        $_SESSION['error'] = 'No tienes permisos para acceder a esta sección.';
        header('Location: ' . BASE_URL . '/ventas', true, 302);
        exit;
    }
}

// Rutas que no requieren login
if ($url === 'login' && $method === 'POST') {
    (new AuthController($pdo))->login();
    return;
}
if ($url === 'logout') {
    (new AuthController($pdo))->logout();
    return;
}
if ($url === '' || $url === false) {
    (new HomeController())->index();
    return;
}

// Requieren sesión
if (empty($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . '/', true, 302);
    exit;
}

// Dashboard
if ($url === 'dashboard') {
    require APP_PATH . '/views/dashboard/index.php';
    return;
}

// Categorías (Notas.txt punto 7)
if ($module === 'categorias') {
    requiereRol('administrador');
    $ctrl = new CategoriaController($pdo);
    if ($action === 'crear') { $ctrl->crear(); return; }
    if ($action === 'guardar' && $method === 'POST') { $ctrl->guardar(); return; }
    if ($action === 'editar' && $id) { $ctrl->editar($id); return; }
    if ($action === 'actualizar' && $id && $method === 'POST') { $ctrl->actualizar($id); return; }
    if ($action === 'eliminar' && $id && $method === 'POST') { $ctrl->eliminar($id); return; }
    $ctrl->index();
    return;
}

// Proveedores (Notas.txt punto 10)
if ($module === 'proveedores') {
    requiereRol('administrador');
    $ctrl = new ProveedorController($pdo);
    if ($action === 'crear') { $ctrl->crear(); return; }
    if ($action === 'guardar' && $method === 'POST') { $ctrl->guardar(); return; }
    if ($action === 'editar' && $id) { $ctrl->editar($id); return; }
    if ($action === 'actualizar' && $id && $method === 'POST') { $ctrl->actualizar($id); return; }
    if ($action === 'eliminar' && $id && $method === 'POST') { $ctrl->eliminar($id); return; }
    $ctrl->index();
    return;
}

// Productos (Notas.txt 1-6, 8, 9)
if ($module === 'productos') {
    requiereRol('administrador');
    $ctrl = new ProductoController($pdo);
    if ($action === 'crear') { $ctrl->crear(); return; }
    if ($action === 'guardar' && $method === 'POST') { $ctrl->guardar(); return; }
    if ($action === 'editar' && $id) { $ctrl->editar($id); return; }
    if ($action === 'actualizar' && $id && $method === 'POST') { $ctrl->actualizar($id); return; }
    if ($action === 'eliminar' && $id && $method === 'POST') { $ctrl->eliminar($id); return; }
    $ctrl->index();
    return;
}

// Empleados (solo administrador - Notas.txt 26, 27)
if ($module === 'empleados') {
    requiereRol('administrador');
    $ctrl = new EmpleadoController($pdo);
    if ($action === 'crear') { $ctrl->crear(); return; }
    if ($action === 'guardar' && $method === 'POST') { $ctrl->guardar(); return; }
    if ($action === 'editar' && $id) { $ctrl->editar($id); return; }
    if ($action === 'actualizar' && $id && $method === 'POST') { $ctrl->actualizar($id); return; }
    if ($action === 'eliminar' && $id && $method === 'POST') { $ctrl->eliminar($id); return; }
    $ctrl->index();
    return;
}

// Panel de ventas (Notas.txt 11-15)
if ($module === 'ventas') {
    $ctrl = new VentaController($pdo);

    // Admin: solo historial del día
    if (($_SESSION['usuario_rol'] ?? '') === 'administrador') {
        if ($action === 'hoy') { $ctrl->historialHoy(); return; }
        header('Location: ' . BASE_URL . '/ventas/hoy', true, 302);
        exit;
    }

    // Empleado/Cajero: ventas operativas
    if ($action === 'agregar' && $method === 'POST') { $ctrl->agregar(); return; }
    if ($action === 'agregar-codigo' && $method === 'POST') { $ctrl->agregarCodigo(); return; }
    if ($action === 'quitar-protegido' && $method === 'POST') { $ctrl->quitarProtegido(); return; }
    if ($action === 'quitar' && $id) { $ctrl->quitar($id); return; }
    if ($action === 'vaciar' && $method === 'POST') { $ctrl->vaciar(); return; }
    if ($action === 'guardar' && $method === 'POST') { $ctrl->guardar(); return; }
    $ctrl->index();
    return;
}

// 404
http_response_code(404);
echo '<h1>404 - Página no encontrada</h1><p><a href="' . BASE_URL . '/dashboard">Ir al inicio</a></p>';
