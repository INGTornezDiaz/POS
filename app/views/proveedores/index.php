<?php $titulo = 'Proveedores'; require APP_PATH . '/views/layout/header.php'; ?>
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

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Proveedores</h2>
    <a href="<?= BASE_URL ?>/proveedores/crear" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nuevo proveedor</a>
</div>

<?php if (!empty($faltantes)): ?>
    <div class="card mb-3">
        <div class="card-header bg-warning-subtle">
            <strong><i class="bi bi-exclamation-triangle me-1"></i>Estimado de faltantes por proveedor</strong>
            <span class="text-muted small ms-2">(stock mínimo vs actual)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>Proveedor</th>
                        <th class="text-end">Productos bajo mínimo</th>
                        <th class="text-end">Unidades faltantes (estimado)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($faltantes as $f): ?>
                        <tr>
                            <td><?= htmlspecialchars($f['proveedor_nombre']) ?></td>
                            <td class="text-end"><?= (int)$f['productos_bajo_minimo'] ?></td>
                            <td class="text-end fw-semibold"><?= (int)$f['faltantes_totales'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Contacto</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Estado</th>
                    <th width="140">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($proveedores)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No hay proveedores. <a href="<?= BASE_URL ?>/proveedores/crear">Registrar uno</a>.</td></tr>
                <?php else: ?>
                    <?php foreach ($proveedores as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= htmlspecialchars($p['contacto'] ?? '') ?></td>
                            <td><?= htmlspecialchars($p['telefono'] ?? '') ?></td>
                            <td><?= htmlspecialchars($p['email'] ?? '') ?></td>
                            <td><span class="badge bg-<?= $p['activo'] ? 'success' : 'secondary' ?>"><?= $p['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
                            <td>
                                <a href="<?= BASE_URL ?>/proveedores/editar/<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="<?= BASE_URL ?>/proveedores/eliminar/<?= (int)$p['id'] ?>" class="d-inline" onsubmit="return confirm('¿Eliminar este proveedor?');">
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
