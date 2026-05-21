<?php
$titulo = 'Inicio';
$nombre = $_SESSION['usuario_nombre'] ?? 'Usuario';
require APP_PATH . '/views/layout/header.php';
?>
<?php if (($_SESSION['usuario_rol'] ?? '') === 'administrador'): ?>
    <?php
    $fecha = $_GET['fecha'] ?? date('Y-m-d');
    $ventaModel = new Venta($pdo);
    $resumen = $ventaModel->resumenDelDia($fecha);
    $porHora = $ventaModel->ventasPorHoraDelDia($fecha);
    $topProductos = $ventaModel->topProductosDelDia($fecha, 8);

    $labelsHora = [];
    $dataVentasHora = [];
    $dataTotalHora = [];
    for ($h = 0; $h < 24; $h++) {
        $labelsHora[] = str_pad((string)$h, 2, '0', STR_PAD_LEFT) . ':00';
        $dataVentasHora[$h] = 0;
        $dataTotalHora[$h] = 0;
    }
    foreach ($porHora as $r) {
        $hora = (int)($r['hora'] ?? 0);
        $dataVentasHora[$hora] = (int)($r['ventas'] ?? 0);
        $dataTotalHora[$hora] = (float)($r['total'] ?? 0);
    }

    $topLabels = [];
    $topCantidades = [];
    foreach ($topProductos as $tp) {
        $topLabels[] = (string)($tp['producto_nombre'] ?? '');
        $topCantidades[] = (float)($tp['cantidad'] ?? 0);
    }
    ?>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 class="mb-0">Dashboard (Administrador)</h2>
            <div class="text-muted small">Productividad y ventas del día</div>
        </div>
        <form method="GET" action="<?= BASE_URL ?>/dashboard" class="d-flex gap-2 align-items-center">
            <input type="date" name="fecha" class="form-control" value="<?= htmlspecialchars($fecha) ?>">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Ver</button>
            <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/ventas/hoy?fecha=<?= urlencode($fecha) ?>"><i class="bi bi-receipt"></i> Detalle</a>
        </form>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card p-3">
                <div class="text-muted small">Ventas completadas</div>
                <div class="fs-3 fw-semibold"><?= (int)$resumen['ventas_count'] ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <div class="text-muted small">Total vendido</div>
                <div class="fs-3 fw-semibold">$<?= number_format((float)$resumen['total_ventas'], 2) ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <div class="text-muted small">Ticket promedio</div>
                <div class="fs-3 fw-semibold">$<?= number_format((float)$resumen['ticket_promedio'], 2) ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <div class="text-muted small">Ítems vendidos</div>
                <div class="fs-3 fw-semibold"><?= number_format((float)$resumen['items_vendidos'], 0) ?></div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="fw-semibold">Ventas por hora</div>
                    <div class="text-muted small"># ventas y total $</div>
                </div>
                <canvas id="chartVentasHora" height="120"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-3">
                <div class="fw-semibold mb-2">Top productos del día</div>
                <?php if (empty($topProductos)): ?>
                    <p class="text-muted mb-0">Aún no hay ventas para generar ranking.</p>
                <?php else: ?>
                    <canvas id="chartTopProductos" height="200"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
    (() => {
        const labels = <?= json_encode($labelsHora, JSON_UNESCAPED_UNICODE) ?>;
        const ventas = <?= json_encode(array_values($dataVentasHora), JSON_UNESCAPED_UNICODE) ?>;
        const total = <?= json_encode(array_values($dataTotalHora), JSON_UNESCAPED_UNICODE) ?>;

        const ctx = document.getElementById('chartVentasHora');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Ventas',
                            data: ventas,
                            borderColor: '#0e8a94',
                            backgroundColor: 'rgba(14,138,148,0.10)',
                            tension: 0.25,
                            yAxisID: 'yVentas'
                        },
                        {
                            label: 'Total ($)',
                            data: total,
                            borderColor: '#198754',
                            backgroundColor: 'rgba(25,135,84,0.10)',
                            tension: 0.25,
                            yAxisID: 'yTotal'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        yVentas: { beginAtZero: true, position: 'left', ticks: { precision: 0 } },
                        yTotal: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } }
                    }
                }
            });
        }

        const topLabels = <?= json_encode($topLabels, JSON_UNESCAPED_UNICODE) ?>;
        const topData = <?= json_encode($topCantidades, JSON_UNESCAPED_UNICODE) ?>;
        const ctx2 = document.getElementById('chartTopProductos');
        if (ctx2 && topLabels.length) {
            new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: topLabels,
                    datasets: [{
                        label: 'Cantidad vendida',
                        data: topData,
                        backgroundColor: 'rgba(19,168,179,0.35)',
                        borderColor: '#13a8b3',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    scales: {
                        x: { beginAtZero: true, ticks: { precision: 0 } }
                    },
                    plugins: { legend: { display: false } }
                }
            });
        }
    })();
    </script>
<?php else: ?>
    <div class="card p-4">
        <h2 class="mb-3">Bienvenido, <?= htmlspecialchars($nombre) ?></h2>
        <p class="text-muted mb-0">
            En tu perfil de empleado puedes realizar <strong>ventas</strong> escaneando productos y administrando el carrito.
        </p>
    </div>
<?php endif; ?>
<?php require APP_PATH . '/views/layout/footer.php'; ?>
