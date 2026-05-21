<?php
/**
 * Modelo Producto - Notas.txt 1-6, 8, 9 (CRUD, código barras, inventario, precios, alertas)
 */

class Producto
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function todos(array $filtros = []): array
    {
        $sql = 'SELECT p.*, c.nombre AS categoria_nombre, pr.nombre AS proveedor_nombre
                FROM productos p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                LEFT JOIN proveedores pr ON p.proveedor_id = pr.id
                WHERE 1=1';
        $params = [];
        if (!empty($filtros['busqueda'])) {
            $termRaw = trim((string) $filtros['busqueda']);
            $exacta = !empty($filtros['busqueda_exacta']);
            if ($exacta) {
                $sql .= ' AND (p.nombre = ? OR p.codigo_barras = ?)';
                $params[] = $termRaw;
                $params[] = $termRaw;
            } else {
                $sql .= ' AND (p.nombre LIKE ? OR p.codigo_barras LIKE ?)';
                $term = '%' . $termRaw . '%';
                $params[] = $term;
                $params[] = $term;
            }
        }
        if (isset($filtros['categoria_id']) && $filtros['categoria_id'] !== '') {
            $sql .= ' AND p.categoria_id = ?';
            $params[] = (int) $filtros['categoria_id'];
        }
        if (isset($filtros['bajo_stock']) && $filtros['bajo_stock']) {
            $sql .= ' AND p.stock_actual <= p.stock_minimo AND p.stock_minimo > 0';
        }
        $sql .= ' ORDER BY p.nombre';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function porId(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM productos WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function porCodigoBarras(string $codigo): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM productos WHERE codigo_barras = ? AND activo = 1 LIMIT 1');
        $stmt->execute([trim($codigo)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function crear(array $datos): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO productos (codigo_barras, nombre, descripcion, categoria_id, proveedor_id, precio_venta, precio_compra, stock_actual, stock_minimo, descuento_porcentaje, activo)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            trim($datos['codigo_barras'] ?? '') ?: null,
            trim($datos['nombre'] ?? ''),
            trim($datos['descripcion'] ?? '') ?: null,
            !empty($datos['categoria_id']) ? (int)$datos['categoria_id'] : null,
            !empty($datos['proveedor_id']) ? (int)$datos['proveedor_id'] : null,
            (float)($datos['precio_venta'] ?? 0),
            (float)($datos['precio_compra'] ?? 0),
            (int)($datos['stock_actual'] ?? 0),
            (int)($datos['stock_minimo'] ?? 0),
            (float)($datos['descuento_porcentaje'] ?? 0),
            !empty($datos['activo']) ? 1 : 0,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE productos SET codigo_barras = ?, nombre = ?, descripcion = ?, categoria_id = ?, proveedor_id = ?, precio_venta = ?, precio_compra = ?, stock_actual = ?, stock_minimo = ?, descuento_porcentaje = ?, activo = ? WHERE id = ?'
        );
        return $stmt->execute([
            trim($datos['codigo_barras'] ?? '') ?: null,
            trim($datos['nombre'] ?? ''),
            trim($datos['descripcion'] ?? '') ?: null,
            !empty($datos['categoria_id']) ? (int)$datos['categoria_id'] : null,
            !empty($datos['proveedor_id']) ? (int)$datos['proveedor_id'] : null,
            (float)($datos['precio_venta'] ?? 0),
            (float)($datos['precio_compra'] ?? 0),
            (int)($datos['stock_actual'] ?? 0),
            (int)($datos['stock_minimo'] ?? 0),
            (float)($datos['descuento_porcentaje'] ?? 0),
            !empty($datos['activo']) ? 1 : 0,
            $id,
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM productos WHERE id = ?');
        return $stmt->execute([$id]);
    }

    /** Productos con stock por debajo del mínimo (alertas - punto 9) */
    public function conBajoStock(): array
    {
        $stmt = $this->pdo->query(
            'SELECT * FROM productos WHERE activo = 1 AND stock_minimo > 0 AND stock_actual <= stock_minimo ORDER BY stock_actual ASC'
        );
        return $stmt->fetchAll();
    }
}
