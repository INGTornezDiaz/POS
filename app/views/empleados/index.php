<?php $titulo = 'Empleados'; require APP_PATH . '/views/layout/header.php'; ?>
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
    <h2 class="mb-0">Empleados</h2>
    <a href="<?= BASE_URL ?>/empleados/crear" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Agregar empleado</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th width="140">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($empleados)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No hay empleados. <a href="<?= BASE_URL ?>/empleados/crear">Agregar uno</a>.</td></tr>
                <?php else: ?>
                    <?php foreach ($empleados as $e): ?>
                        <tr>
                            <td><?= htmlspecialchars($e['nombre']) ?></td>
                            <td><?= htmlspecialchars($e['usuario']) ?></td>
                            <td><span class="badge bg-<?= $e['rol'] === 'administrador' ? 'primary' : 'info' ?>"><?= htmlspecialchars($e['rol']) ?></span></td>
                            <td><span class="badge bg-<?= $e['activo'] ? 'success' : 'secondary' ?>"><?= $e['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
                            <td>
                                <a href="<?= BASE_URL ?>/empleados/editar/<?= (int)$e['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <?php if ($e['id'] != ($_SESSION['usuario_id'] ?? 0)): ?>
                                    <form method="POST" action="<?= BASE_URL ?>/empleados/eliminar/<?= (int)$e['id'] ?>" class="d-inline" onsubmit="return confirm('¿Eliminar este empleado?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_PATH . '/views/layout/footer.php'; ?>
