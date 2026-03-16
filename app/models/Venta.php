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
}
