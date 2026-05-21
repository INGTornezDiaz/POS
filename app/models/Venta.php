<?php
/**
 * Modelo Venta - registrar venta, detalle y actualizar stock (Notas.txt 11-15)
 */

class Venta
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Registra una venta: cabecera, detalle y descuenta stock
     * @param int $usuarioId
     * @param array $items [ ['producto_id' => 1, 'cantidad' => 2, 'precio_unitario' => 10.00], ... ]
     * @param float $descuentoTotal
     */
    public function registrar(int $usuarioId, array $items, float $descuentoTotal = 0): int
    {
        if (empty($items)) {
            throw new InvalidArgumentException('El carrito está vacío.');
        }
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += ($item['precio_unitario'] * $item['cantidad']) - ($item['descuento'] ?? 0);
        }
        $total = $subtotal - $descuentoTotal;
        $numeroTicket = 'T-' . date('Ymd') . '-' . str_pad((string)(time() % 100000), 5, '0', STR_PAD_LEFT);

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO ventas (usuario_id, subtotal, descuento_total, total, numero_ticket) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$usuarioId, $subtotal, $descuentoTotal, $total, $numeroTicket]);
            $ventaId = (int) $this->pdo->lastInsertId();

            $stmtDet = $this->pdo->prepare(
                'INSERT INTO ventas_detalle (venta_id, producto_id, cantidad, precio_unitario, descuento, subtotal) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmtStock = $this->pdo->prepare('UPDATE productos SET stock_actual = stock_actual - ? WHERE id = ?');

            foreach ($items as $item) {
                $itemSubtotal = ($item['precio_unitario'] * $item['cantidad']) - ($item['descuento'] ?? 0);
                $stmtDet->execute([
                    $ventaId,
                    $item['producto_id'],
                    $item['cantidad'],
                    $item['precio_unitario'],
                    $item['descuento'] ?? 0,
                    $itemSubtotal,
                ]);
                $stmtStock->execute([(float) $item['cantidad'], $item['producto_id']]);
            }

            $this->pdo->commit();
            return $ventaId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /** Lista ventas del día (para administrador) */
    public function listarDelDia(?string $fecha = null): array
    {
        // $fecha formato YYYY-MM-DD. Si viene null, usa la fecha actual del servidor.
        $fecha = $fecha ?: date('Y-m-d');
        $stmt = $this->pdo->prepare(
            "SELECT v.id, v.fecha_hora, v.numero_ticket, v.subtotal, v.descuento_total, v.total, v.estado,
                    u.nombre AS usuario_nombre, u.usuario AS usuario_usuario
             FROM ventas v
             INNER JOIN usuarios u ON u.id = v.usuario_id
             WHERE DATE(v.fecha_hora) = ?
             ORDER BY v.fecha_hora DESC"
        );
        $stmt->execute([$fecha]);
        return $stmt->fetchAll();
    }

    /** KPIs del día: total, #ventas, ticket promedio, items vendidos */
    public function resumenDelDia(?string $fecha = null): array
    {
        $fecha = $fecha ?: date('Y-m-d');
        $stmt = $this->pdo->prepare(
            "SELECT
                COUNT(*) AS ventas_count,
                COALESCE(SUM(v.total), 0) AS total_ventas,
                COALESCE(AVG(v.total), 0) AS ticket_promedio
             FROM ventas v
             WHERE DATE(v.fecha_hora) = ?
               AND v.estado = 'completada'"
        );
        $stmt->execute([$fecha]);
        $row = $stmt->fetch() ?: [];

        $stmt2 = $this->pdo->prepare(
            "SELECT COALESCE(SUM(vd.cantidad), 0) AS items_vendidos
             FROM ventas v
             INNER JOIN ventas_detalle vd ON vd.venta_id = v.id
             WHERE DATE(v.fecha_hora) = ?
               AND v.estado = 'completada'"
        );
        $stmt2->execute([$fecha]);
        $row2 = $stmt2->fetch() ?: [];

        return [
            'fecha' => $fecha,
            'ventas_count' => (int)($row['ventas_count'] ?? 0),
            'total_ventas' => (float)($row['total_ventas'] ?? 0),
            'ticket_promedio' => (float)($row['ticket_promedio'] ?? 0),
            'items_vendidos' => (float)($row2['items_vendidos'] ?? 0),
        ];
    }

    /** Serie por hora del día: ventas y total */
    public function ventasPorHoraDelDia(?string $fecha = null): array
    {
        $fecha = $fecha ?: date('Y-m-d');
        $stmt = $this->pdo->prepare(
            "SELECT HOUR(v.fecha_hora) AS hora,
                    COUNT(*) AS ventas,
                    COALESCE(SUM(v.total), 0) AS total
             FROM ventas v
             WHERE DATE(v.fecha_hora) = ?
               AND v.estado = 'completada'
             GROUP BY HOUR(v.fecha_hora)
             ORDER BY hora ASC"
        );
        $stmt->execute([$fecha]);
        return $stmt->fetchAll();
    }

    /** Top productos del día por cantidad y por total */
    public function topProductosDelDia(?string $fecha = null, int $limit = 10): array
    {
        $fecha = $fecha ?: date('Y-m-d');
        $limit = max(1, min(50, $limit));
        $stmt = $this->pdo->prepare(
            "SELECT p.id AS producto_id,
                    p.nombre AS producto_nombre,
                    COALESCE(SUM(vd.cantidad), 0) AS cantidad,
                    COALESCE(SUM(vd.subtotal), 0) AS total
             FROM ventas v
             INNER JOIN ventas_detalle vd ON vd.venta_id = v.id
             INNER JOIN productos p ON p.id = vd.producto_id
             WHERE DATE(v.fecha_hora) = ?
               AND v.estado = 'completada'
             GROUP BY p.id, p.nombre
             ORDER BY cantidad DESC, total DESC
             LIMIT {$limit}"
        );
        $stmt->execute([$fecha]);
        return $stmt->fetchAll();
    }
}
