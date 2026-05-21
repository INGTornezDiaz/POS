<?php
$titulo = $proveedor ? 'Editar proveedor' : 'Nuevo proveedor';
$esEdicion = (bool) $proveedor;
require APP_PATH . '/views/layout/header.php';
?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="card p-4" style="max-width: 600px;">
    <h2 class="mb-4"><?= $esEdicion ? 'Editar proveedor' : 'Nuevo proveedor' ?></h2>
    <form method="POST" action="<?= $esEdicion ? BASE_URL . '/proveedores/actualizar/' . (int)$proveedor['id'] : BASE_URL . '/proveedores/guardar' ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($proveedor['nombre'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="contacto" class="form-label">Contacto</label>
            <input type="text" class="form-control" id="contacto" name="contacto" value="<?= htmlspecialchars($proveedor['contacto'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($proveedor['telefono'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($proveedor['email'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="direccion" class="form-label">Dirección</label>
            <input type="text" class="form-control" id="direccion" name="direccion" value="<?= htmlspecialchars($proveedor['direccion'] ?? '') ?>">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" <?= ($proveedor['activo'] ?? 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="activo">Activo</label>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><?= $esEdicion ? 'Guardar cambios' : 'Guardar' ?></button>
            <a href="<?= BASE_URL ?>/proveedores" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</div>
<?php require APP_PATH . '/views/layout/footer.php'; ?>
