<?php
$titulo = $categoria ? 'Editar categoría' : 'Nueva categoría';
$esEdicion = (bool) $categoria;
require APP_PATH . '/views/layout/header.php';
?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="card p-4" style="max-width: 600px;">
    <h2 class="mb-4"><?= $esEdicion ? 'Editar categoría' : 'Nueva categoría' ?></h2>
    <form method="POST" action="<?= $esEdicion ? BASE_URL . '/categorias/actualizar/' . (int)$categoria['id'] : BASE_URL . '/categorias/guardar' ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($categoria['nombre'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="2"><?= htmlspecialchars($categoria['descripcion'] ?? '') ?></textarea>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" <?= ($categoria['activo'] ?? 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="activo">Activa</label>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><?= $esEdicion ? 'Guardar cambios' : 'Guardar' ?></button>
            <a href="<?= BASE_URL ?>/categorias" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</div>
<?php require APP_PATH . '/views/layout/footer.php'; ?>
