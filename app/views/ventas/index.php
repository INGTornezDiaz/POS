<?php
$titulo = 'Ventas';
require APP_PATH . '/views/layout/header.php';
$carrito = $_SESSION['carrito'] ?? [];
$totalCarrito = 0;
foreach ($carrito as $item) {
    $totalCarrito += $item['precio_unitario'] * $item['cantidad'];
}
?>
<?php if (!empty($_SESSION['mensaje'])): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_SESSION['mensaje']); unset($_SESSION['mensaje']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <h2 class="mb-3">Productos disponibles</h2>
        <form method="GET" action="<?= BASE_URL ?>/ventas" class="row g-2 mb-3">
            <div class="col-md-6">
                <input type="text" name="q" class="form-control" placeholder="Buscar por nombre o código..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <select name="categoria_id" class="form-select">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= (isset($_GET['categoria_id']) && $_GET['categoria_id'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-search"></i> Buscar</button>
            </div>
        </form>

        <div class="row g-3">
            <?php if (empty($productos)): ?>
                <div class="col-12"><p class="text-muted">No hay productos para mostrar. El administrador debe agregar productos.</p></div>
            <?php else: ?>
                <?php foreach ($productos as $p): ?>
                    <?php if (!$p['activo'] || $p['stock_actual'] <= 0) continue; ?>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h6 class="card-title text-truncate" title="<?= htmlspecialchars($p['nombre']) ?>"><?= htmlspecialchars($p['nombre']) ?></h6>
                                <p class="card-text small text-muted mb-1"><?= htmlspecialchars($p['codigo_barras'] ?? 'Sin código') ?></p>
                                <p class="fw-bold text-success mb-2">$<?= number_format($p['precio_venta'], 2) ?> <span class="small fw-normal text-muted">(Stock: <?= (int)$p['stock_actual'] ?>)</span></p>
                                <form method="POST" action="<?= BASE_URL ?>/ventas/agregar" class="d-flex gap-1">
                                    <input type="hidden" name="producto_id" value="<?= (int)$p['id'] ?>">
                                    <input type="number" name="cantidad" value="1" min="1" max="<?= (int)$p['stock_actual'] ?>" class="form-control form-control-sm" style="width: 70px;">
                                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i class="bi bi-cart-plus"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4 mt-4 mt-lg-0">
        <div class="card sticky-top">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cart3 me-2"></i>Carrito</span>
                <?php if (!empty($carrito)): ?>
                    <a href="<?= BASE_URL ?>/ventas/vaciar" class="btn btn-sm btn-light" onclick="return confirm('¿Vaciar el carrito?');">Vaciar</a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (empty($carrito)): ?>
                    <p class="text-muted mb-0">El carrito está vacío. Añade productos desde la lista.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush mb-3">
                        <?php foreach ($carrito as $key => $item): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <strong><?= htmlspecialchars($item['nombre']) ?></strong><br>
                                    <small class="text-muted"><?= (float)$item['cantidad'] ?> × $<?= number_format($item['precio_unitario'], 2) ?></small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary">$<?= number_format($item['precio_unitario'] * $item['cantidad'], 2) ?></span>
                                    <a href="<?= BASE_URL ?>/ventas/quitar/<?= (int)$item['producto_id'] ?>" class="btn btn-sm btn-outline-danger" title="Quitar"><i class="bi bi-trash"></i></a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <strong>Total:</strong>
                        <strong class="text-primary">$<?= number_format($totalCarrito, 2) ?></strong>
                    </div>
                    <form method="POST" action="<?= BASE_URL ?>/ventas/guardar">
                        <input type="hidden" name="descuento_total" value="0">
                        <button type="submit" class="btn btn-success w-100"><i class="bi bi-check2-circle me-2"></i>Realizar venta</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require APP_PATH . '/views/layout/footer.php'; ?>
