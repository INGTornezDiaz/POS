<?php
$titulo = $titulo ?? 'Punto de Venta';
$nombre = $_SESSION['usuario_nombre'] ?? 'Usuario';
$rol    = $_SESSION['usuario_rol'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?> - Punto de Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f5f5f5; padding-bottom: 2rem; }
        .card { border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
        .navbar { background: linear-gradient(135deg, #13a8b3, #0e8a94) !important; }
        .nav-link { color: rgba(255,255,255,0.9) !important; }
        .nav-link:hover { color: #fff !important; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= BASE_URL ?>/dashboard">Punto de Venta</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/dashboard"><i class="bi bi-house me-1"></i>Inicio</a></li>
                    <?php if (($rol ?? '') === 'administrador'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/ventas/hoy"><i class="bi bi-receipt me-1"></i>Ventas del día</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/ventas"><i class="bi bi-cart-check me-1"></i>Ventas</a></li>
                    <?php endif; ?>
                    <?php if (($rol ?? '') === 'administrador'): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/productos"><i class="bi bi-box-seam me-1"></i>Productos</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/categorias"><i class="bi bi-tags me-1"></i>Categorías</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/proveedores"><i class="bi bi-truck me-1"></i>Proveedores</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/empleados"><i class="bi bi-people me-1"></i>Empleados</a></li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <i class="bi bi-person-circle me-2"></i>
                    <span class="me-3"><?= htmlspecialchars($nombre) ?> (<?= htmlspecialchars($rol) ?>)</span>
                    <a href="<?= BASE_URL ?>/logout" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
                </div>
            </div>
        </div>
    </nav>
    <div class="container">
