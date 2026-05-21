<?php $titulo = 'Categorías'; require APP_PATH . '/views/layout/header.php'; ?>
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
    <h2 class="mb-0">Categorías de productos</h2>
    <a href="<?= BASE_URL ?>/categorias/crear" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nueva categoría</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th width="140">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categorias)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">No hay categorías. <a href="<?= BASE_URL ?>/categorias/crear">Crear una</a>.</td></tr>
                <?php else: ?>
                    <?php foreach ($categorias as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['nombre']) ?></td>
                            <td><?= htmlspecialchars($c['descripcion'] ?? '') ?></td>
                            <td><span class="badge bg-<?= $c['activo'] ? 'success' : 'secondary' ?>"><?= $c['activo'] ? 'Activa' : 'Inactiva' ?></span></td>
                            <td>
                                <a href="<?= BASE_URL ?>/categorias/editar/<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="<?= BASE_URL ?>/categorias/eliminar/<?= (int)$c['id'] ?>" class="d-inline" onsubmit="return confirm('¿Eliminar esta categoría?');">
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
