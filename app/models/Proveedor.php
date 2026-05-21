<?php
/**
 * Modelo Proveedor - Notas.txt punto 10 (Registro de proveedores)
 */

class Proveedor
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function todos(bool $soloActivos = false): array
    {
        $sql = 'SELECT id, nombre, contacto, telefono, email, direccion, activo, created_at FROM proveedores';
        if ($soloActivos) {
            $sql .= ' WHERE activo = 1';
        }
        $sql .= ' ORDER BY nombre';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function porId(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM proveedores WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function crear(array $datos): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO proveedores (nombre, contacto, telefono, email, direccion, activo) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            trim($datos['nombre'] ?? ''),
            trim($datos['contacto'] ?? '') ?: null,
            trim($datos['telefono'] ?? '') ?: null,
            trim($datos['email'] ?? '') ?: null,
            trim($datos['direccion'] ?? '') ?: null,
            !empty($datos['activo']) ? 1 : 0,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE proveedores SET nombre = ?, contacto = ?, telefono = ?, email = ?, direccion = ?, activo = ? WHERE id = ?'
        );
        return $stmt->execute([
            trim($datos['nombre'] ?? ''),
            trim($datos['contacto'] ?? '') ?: null,
            trim($datos['telefono'] ?? '') ?: null,
            trim($datos['email'] ?? '') ?: null,
            trim($datos['direccion'] ?? '') ?: null,
            !empty($datos['activo']) ? 1 : 0,
            $id,
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM proveedores WHERE id = ?');
        return $stmt->execute([$id]);
    }

    /**
     * Estimado de faltantes por proveedor, basado en stock_minimo vs stock_actual.
     * Regresa filas con: proveedor_id, proveedor_nombre, productos_bajo_minimo, faltantes_totales
     */
    public function faltantesEstimados(): array
    {
        $stmt = $this->pdo->query(
            "SELECT pr.id AS proveedor_id,
                    pr.nombre AS proveedor_nombre,
                    COUNT(p.id) AS productos_bajo_minimo,
                    SUM(GREATEST(p.stock_minimo - p.stock_actual, 0)) AS faltantes_totales
             FROM proveedores pr
             INNER JOIN productos p ON p.proveedor_id = pr.id
             WHERE pr.activo = 1
               AND p.activo = 1
               AND p.stock_minimo > 0
               AND p.stock_actual < p.stock_minimo
             GROUP BY pr.id, pr.nombre
             ORDER BY faltantes_totales DESC, pr.nombre ASC"
        );
        return $stmt->fetchAll();
    }
}
