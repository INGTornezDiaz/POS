<?php $titulo = 'Productos'; require APP_PATH . '/views/layout/header.php'; ?>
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

<?php if (!empty($bajoStock)): ?>
    <div class="alert alert-warning alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <strong>Alertas de stock:</strong> <?= count($bajoStock) ?> producto(s) con stock bajo o agotado.
        <a href="<?= BASE_URL ?>/productos?bajo_stock=1" class="alert-link">Ver filtrado</a>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h2 class="mb-0">Productos</h2>
    <a href="<?= BASE_URL ?>/productos/crear" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nuevo producto</a>
</div>

<form method="GET" action="<?= BASE_URL ?>/productos" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" class="form-control" placeholder="Buscar por nombre o código..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
    </div>
    <div class="col-md-3">
        <select name="categoria_id" class="form-select">
            <option value="">Todas las categorías</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= (isset($_GET['categoria_id']) && $_GET['categoria_id'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-auto">
        <div class="form-check">
            <input type="checkbox" name="bajo_stock" id="bajo_stock" class="form-check-input" value="1" <?= !empty($_GET['bajo_stock']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="bajo_stock">Solo bajo stock</label>
        </div>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i> Buscar</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio venta</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th width="120">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($productos)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No hay productos. <a href="<?= BASE_URL ?>/productos/crear">Agregar uno</a>.</td></tr>
                <?php else: ?>
                    <?php foreach ($productos as $p): ?>
                        <?php $stockBajo = $p['stock_minimo'] > 0 && $p['stock_actual'] <= $p['stock_minimo']; ?>
                        <tr class="<?= $stockBajo ? 'table-warning' : '' ?>">
                            <td><?= htmlspecialchars($p['codigo_barras'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= htmlspecialchars($p['categoria_nombre'] ?? '—') ?></td>
                            <td>$<?= number_format($p['precio_venta'], 2) ?></td>
                            <td>
                                <?= (int)$p['stock_actual'] ?>
                                <?php if ($stockBajo): ?><span class="badge bg-warning text-dark">Bajo</span><?php endif; ?>
                            </td>
                            <td><span class="badge bg-<?= $p['activo'] ? 'success' : 'secondary' ?>"><?= $p['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
                            <td>
                                <a href="<?= BASE_URL ?>/productos/editar/<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="<?= BASE_URL ?>/productos/eliminar/<?= (int)$p['id'] ?>" class="d-inline" onsubmit="return confirm('¿Eliminar este producto?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/views/layout/footer.php'; ?>
