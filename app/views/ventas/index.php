<?php
$titulo = 'Ventas';
require APP_PATH . '/views/layout/header.php';
$carrito = $_SESSION['carrito'] ?? [];
$usuarioSesion = $_SESSION['usuario_usuario'] ?? '';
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
        <form method="POST" action="<?= BASE_URL ?>/ventas/agregar-codigo" class="row g-2 mb-3" autocomplete="off">
            <?= csrf_field() ?>
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                    <input type="text" name="codigo_barras" class="form-control" placeholder="Escanea el código de barras..." autofocus>
                </div>
                <div class="form-text">Tip: el escáner normalmente envía el código y Enter automáticamente.</div>
            </div>
            <div class="col-md-2">
                <input type="number" name="cantidad" value="1" min="1" class="form-control" title="Cantidad">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Agregar</button>
            </div>
        </form>
        <form method="GET" action="<?= BASE_URL ?>/ventas" class="row g-2 mb-3" id="filtrosVentas">
            <div class="col-md-6">
                <input type="text" id="q" name="q" class="form-control" placeholder="Buscar por nombre o código..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <select name="categoria_id" class="form-select" id="categoria_id">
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

        <?php
        $productosDisponibles = 0;
        foreach ($productos as $pTmp) {
            if (!empty($pTmp['activo']) && (int)($pTmp['stock_actual'] ?? 0) > 0) {
                $productosDisponibles++;
            }
        }
        ?>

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
                                    <?= csrf_field() ?>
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
                    <form method="POST" action="<?= BASE_URL ?>/ventas/vaciar" onsubmit="return confirm('¿Vaciar el carrito?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-light">Vaciar</button>
                    </form>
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
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger btn-quitar"
                                        title="Cancelar producto"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalCancelarProducto"
                                        data-producto-id="<?= (int)$item['producto_id'] ?>"
                                        data-producto-nombre="<?= htmlspecialchars($item['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                    ><i class="bi bi-trash"></i></button>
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
                        <?= csrf_field() ?>
                        <input type="hidden" name="descuento_total" value="0">
                        <button type="submit" class="btn btn-success w-100"><i class="bi bi-check2-circle me-2"></i>Realizar venta</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal: confirmar cancelación de producto -->
<div class="modal fade" id="modalCancelarProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="<?= BASE_URL ?>/ventas/quitar-protegido">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Cancelar producto del carrito</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="producto_id" id="cancelar_producto_id" value="">
                    <div class="mb-2">
                        <div class="text-muted small">Producto</div>
                        <div class="fw-semibold" id="cancelar_producto_nombre">—</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($usuarioSesion) ?>" readonly>
                    </div>
                    <div class="mb-2">
                        <label for="cancelar_password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" name="password" id="cancelar_password" required placeholder="Ingresa tu contraseña">
                    </div>
                    <div class="form-text">Se solicitará tu contraseña para cancelar este producto.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">No cancelar</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-trash me-1"></i>Cancelar producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    // Auto-aplicar filtro por categoría al seleccionar
    const formFiltros = document.getElementById('filtrosVentas');
    const selectCategoria = document.getElementById('categoria_id');
    const inputQ = document.getElementById('q');
    if (formFiltros && selectCategoria) {
        selectCategoria.addEventListener('change', () => {
            // Solo auto-actualizar cuando NO hay búsqueda
            if (inputQ && inputQ.value.trim() !== '') return;
            formFiltros.submit();
        });
    }

    // Si se buscó algo y sí hubo resultados, limpiar barra y quitar q del URL
    const params = new URLSearchParams(window.location.search);
    const qParam = (params.get('q') || '').trim();
    const hayResultados = <?= (int)($productosDisponibles ?? 0) ?> > 0;
    if (inputQ && qParam !== '' && hayResultados) {
        inputQ.value = '';
        params.delete('q');
        const qs = params.toString();
        const newUrl = window.location.pathname + (qs ? ('?' + qs) : '');
        window.history.replaceState({}, '', newUrl);
    }

    const modal = document.getElementById('modalCancelarProducto');
    if (!modal) return;

    modal.addEventListener('show.bs.modal', (event) => {
        const button = event.relatedTarget;
        if (!button) return;
        const productoId = button.getAttribute('data-producto-id') || '';
        const productoNombre = button.getAttribute('data-producto-nombre') || '—';

        const inputId = document.getElementById('cancelar_producto_id');
        const labelNombre = document.getElementById('cancelar_producto_nombre');
        const inputPass = document.getElementById('cancelar_password');
        if (inputId) inputId.value = productoId;
        if (labelNombre) labelNombre.textContent = productoNombre;
        if (inputPass) inputPass.value = '';
    });

    modal.addEventListener('shown.bs.modal', () => {
        const inputPass = document.getElementById('cancelar_password');
        if (inputPass) inputPass.focus();
    });
})();
</script>
<?php require APP_PATH . '/views/layout/footer.php'; ?>
