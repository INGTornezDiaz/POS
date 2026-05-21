<?php
$titulo = 'Ventas del día';
require APP_PATH . '/views/layout/header.php';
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

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-0">Ventas del día</h2>
        <div class="text-muted small">Solo lectura (administrador)</div>
    </div>
    <form method="GET" action="<?= BASE_URL ?>/ventas/hoy" class="d-flex gap-2 align-items-center">
        <input type="date" name="fecha" class="form-control" value="<?= htmlspecialchars($fecha ?? date('Y-m-d')) ?>">
        <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Ver</button>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Fecha/Hora</th>
                    <th>Ticket</th>
                    <th>Cajero</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-end">Descuento</th>
                    <th class="text-end">Total</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($ventas)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">No hay ventas para esta fecha.</td></tr>
                <?php else: ?>
                    <?php foreach ($ventas as $v): ?>
                        <tr>
                            <td><?= (int)$v['id'] ?></td>
                            <td><?= htmlspecialchars($v['fecha_hora']) ?></td>
                            <td><?= htmlspecialchars($v['numero_ticket'] ?? ('#' . $v['id'])) ?></td>
                            <td><?= htmlspecialchars(($v['usuario_usuario'] ?? '') . ' - ' . ($v['usuario_nombre'] ?? '')) ?></td>
                            <td class="text-end">$<?= number_format((float)$v['subtotal'], 2) ?></td>
                            <td class="text-end">$<?= number_format((float)$v['descuento_total'], 2) ?></td>
                            <td class="text-end fw-semibold">$<?= number_format((float)$v['total'], 2) ?></td>
                            <td><span class="badge bg-<?= ($v['estado'] ?? '') === 'anulada' ? 'secondary' : 'success' ?>"><?= htmlspecialchars($v['estado']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APP_PATH . '/views/layout/footer.php'; ?>

