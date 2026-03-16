<?php
$titulo = 'Inicio';
$nombre = $_SESSION['usuario_nombre'] ?? 'Usuario';
require APP_PATH . '/views/layout/header.php';
?>
<div class="card p-4">
    <h2 class="mb-3">Bienvenido, <?= htmlspecialchars($nombre) ?></h2>
    <p class="text-muted mb-0">Has iniciado sesión correctamente. Usa el menú para acceder a <strong>Productos</strong>, <strong>Categorías</strong> y <strong>Proveedores</strong>. Próximamente: ventas, caja y reportes.</p>
</div>
<?php require APP_PATH . '/views/layout/footer.php'; ?>
