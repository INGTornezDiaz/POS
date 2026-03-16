<?php
/**
 * Modelo Categoria - Notas.txt punto 7 (Categorías de productos)
 */

class Categoria
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function todas(bool $soloActivas = false): array
    {
        $sql = 'SELECT id, nombre, descripcion, activo, created_at FROM categorias';
        if ($soloActivas) {
            $sql .= ' WHERE activo = 1';
        }
        $sql .= ' ORDER BY nombre';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function porId(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM categorias WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function crear(array $datos): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO categorias (nombre, descripcion, activo) VALUES (?, ?, ?)'
        );
        $stmt->execute([
            trim($datos['nombre'] ?? ''),
            trim($datos['descripcion'] ?? '') ?: null,
            !empty($datos['activo']) ? 1 : 0,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE categorias SET nombre = ?, descripcion = ?, activo = ? WHERE id = ?'
        );
        return $stmt->execute([
            trim($datos['nombre'] ?? ''),
            trim($datos['descripcion'] ?? '') ?: null,
            !empty($datos['activo']) ? 1 : 0,
            $id,
        ]);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM categorias WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
