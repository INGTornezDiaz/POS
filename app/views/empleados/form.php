<?php
$titulo = $empleado ? 'Editar empleado' : 'Agregar empleado';
$esEdicion = (bool) $empleado;
require APP_PATH . '/views/layout/header.php';
?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="card p-4" style="max-width: 500px;">
    <h2 class="mb-4"><?= $esEdicion ? 'Editar empleado' : 'Agregar empleado' ?></h2>
    <form method="POST" action="<?= $esEdicion ? BASE_URL . '/empleados/actualizar/' . (int)$empleado['id'] : BASE_URL . '/empleados/guardar' ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre completo *</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($empleado['nombre'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="usuario" class="form-label">Usuario (inicio de sesión) *</label>
            <input type="text" class="form-control" id="usuario" name="usuario" value="<?= htmlspecialchars($empleado['usuario'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña <?= $esEdicion ? '(dejar en blanco para no cambiar)' : '*' ?></label>
            <input type="password" class="form-control" id="password" name="password" <?= $esEdicion ? '' : 'required' ?>>
        </div>
        <div class="mb-3">
            <label for="rol" class="form-label">Rol</label>
            <select class="form-select" id="rol" name="rol">
                <option value="cajero" <?= ($empleado['rol'] ?? '') === 'cajero' ? 'selected' : '' ?>>Cajero</option>
                <option value="administrador" <?= ($empleado['rol'] ?? '') === 'administrador' ? 'selected' : '' ?>>Administrador</option>
            </select>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" <?= ($empleado['activo'] ?? 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="activo">Activo</label>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><?= $esEdicion ? 'Guardar cambios' : 'Guardar' ?></button>
            <a href="<?= BASE_URL ?>/empleados" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</div>
<?php require APP_PATH . '/views/layout/footer.php'; ?>
