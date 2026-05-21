<?php
$titulo = $producto ? 'Editar producto' : 'Nuevo producto';
$esEdicion = (bool) $producto;
require APP_PATH . '/views/layout/header.php';
?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
<?php endif; ?>

<div class="card p-4" style="max-width: 700px;">
    <h2 class="mb-4"><?= $esEdicion ? 'Editar producto' : 'Nuevo producto' ?></h2>
    <form method="POST" action="<?= $esEdicion ? BASE_URL . '/productos/actualizar/' . (int)$producto['id'] : BASE_URL . '/productos/guardar' ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="codigo_barras" class="form-label">Código de barras</label>
                <input type="text" class="form-control" id="codigo_barras" name="codigo_barras" value="<?= htmlspecialchars($producto['codigo_barras'] ?? '') ?>" placeholder="Opcional">
            </div>
            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre *</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($producto['nombre'] ?? '') ?>" required>
            </div>
            <div class="col-12">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="2"><?= htmlspecialchars($producto['descripcion'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="categoria_nombre" class="form-label">Categoría (automática)</label>
                <input
                    class="form-control"
                    id="categoria_nombre"
                    name="categoria_nombre"
                    list="categorias_list"
                    value="<?= htmlspecialchars($categoriaNombre ?? '') ?>"
                    placeholder="Ej: Bebidas, Abarrotes, Limpieza..."
                >
                <datalist id="categorias_list">
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8') ?>"></option>
                    <?php endforeach; ?>
                </datalist>
                <div class="form-text">Si no existe, se creará automáticamente.</div>
            </div>
            <div class="col-md-6">
                <label for="proveedor_id" class="form-label">Proveedor</label>
                <select class="form-select" id="proveedor_id" name="proveedor_id">
                    <option value="">— Sin proveedor —</option>
                    <?php foreach ($proveedores as $pr): ?>
                        <option value="<?= (int)$pr['id'] ?>" <?= (isset($producto['proveedor_id']) && $producto['proveedor_id'] == $pr['id']) ? 'selected' : '' ?>><?= htmlspecialchars($pr['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="precio_venta" class="form-label">Precio de venta</label>
                <input type="number" step="0.01" min="0" class="form-control" id="precio_venta" name="precio_venta" value="<?= htmlspecialchars($producto['precio_venta'] ?? '0') ?>">
            </div>
            <div class="col-md-4">
                <label for="precio_compra" class="form-label">Precio de compra</label>
                <input type="number" step="0.01" min="0" class="form-control" id="precio_compra" name="precio_compra" value="<?= htmlspecialchars($producto['precio_compra'] ?? '0') ?>">
            </div>
            <div class="col-md-4">
                <label for="descuento_porcentaje" class="form-label">Descuento %</label>
                <input type="number" step="0.01" min="0" max="100" class="form-control" id="descuento_porcentaje" name="descuento_porcentaje" value="<?= htmlspecialchars($producto['descuento_porcentaje'] ?? '0') ?>">
            </div>
            <div class="col-md-6">
                <label for="stock_actual" class="form-label">Stock actual</label>
                <input type="number" min="0" class="form-control" id="stock_actual" name="stock_actual" value="<?= htmlspecialchars($producto['stock_actual'] ?? '0') ?>">
            </div>
            <div class="col-md-6">
                <label for="stock_minimo" class="form-label">Stock mínimo (alerta)</label>
                <input type="number" min="0" class="form-control" id="stock_minimo" name="stock_minimo" value="<?= htmlspecialchars($producto['stock_minimo'] ?? '0') ?>">
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" <?= ($producto['activo'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="activo">Activo</label>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary"><?= $esEdicion ? 'Guardar cambios' : 'Guardar' ?></button>
            <a href="<?= BASE_URL ?>/productos" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </form>
</div>
<?php require APP_PATH . '/views/layout/footer.php'; ?>
