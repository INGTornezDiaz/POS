<?php
/**
 * Modelo Usuario - autenticación y datos de sesión
 */

class User
{
    /** @var PDO */
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Busca usuario por nombre de usuario
     * @return array|null Datos del usuario o null
     */
    public function getByUsername(string $usuario): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, nombre, usuario, password_hash, rol, activo FROM usuarios WHERE usuario = ? AND activo = 1 LIMIT 1'
        );
        $stmt->execute([trim($usuario)]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Verifica contraseña y devuelve datos del usuario sin password
     */
    public function authenticate(string $usuario, string $password): ?array
    {
        $user = $this->getByUsername($usuario);
        if (!$user) {
            return null;
        }

        $passwordHash = $user['password_hash'];

        // Compatibilidad con contraseñas antiguas guardadas en texto plano
        if (!str_starts_with($passwordHash, '$')) {
            if (!hash_equals($passwordHash, $password)) {
                return null;
            }
            $this->rehashPassword($user['id'], $password);
        } elseif (!password_verify($password, $passwordHash)) {
            return null;
        }

        unset($user['password_hash']);
        return $user;
    }

    private function rehashPassword(int $userId, string $password): void
    {
        $stmt = $this->pdo->prepare('UPDATE usuarios SET password_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $userId]);
    }

    /**
     * Verifica la contraseña del usuario actual por id.
     * Devuelve true si coincide con el hash (o con texto plano legado).
     */
    public function verifyPasswordById(int $userId, string $password): bool
    {
        $stmt = $this->pdo->prepare('SELECT id, password_hash FROM usuarios WHERE id = ? AND activo = 1 LIMIT 1');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        if (!$row) {
            return false;
        }

        $hash = (string) ($row['password_hash'] ?? '');
        if ($hash === '') {
            return false;
        }

        // Compatibilidad con contraseñas antiguas guardadas en texto plano
        if (!str_starts_with($hash, '$')) {
            if (!hash_equals($hash, $password)) {
                return false;
            }
            $this->rehashPassword((int) $row['id'], $password);
            return true;
        }

        return password_verify($password, $hash);
    }

    /** Lista todos los usuarios/empleados (para administrador) */
    public function getAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, nombre, usuario, rol, activo, created_at FROM usuarios ORDER BY nombre'
        );
        return $stmt->fetchAll();
    }

    /** Obtiene un usuario por ID */
    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM usuarios WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Crea un nuevo empleado/usuario */
    public function create(array $datos): int
    {
        $password = trim($datos['password'] ?? '');
        if ($password === '') {
            throw new InvalidArgumentException('La contraseña es obligatoria.');
        }
        $stmt = $this->pdo->prepare(
            'INSERT INTO usuarios (nombre, usuario, password_hash, rol, activo) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            trim($datos['nombre'] ?? ''),
            trim($datos['usuario'] ?? ''),
            password_hash($password, PASSWORD_DEFAULT),
            in_array($datos['rol'] ?? '', ['administrador', 'cajero']) ? $datos['rol'] : 'cajero',
            !empty($datos['activo']) ? 1 : 0,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /** Actualiza un usuario (contraseña opcional) */
    public function update(int $id, array $datos): bool
    {
        $user = $this->getById($id);
        if (!$user) {
            return false;
        }
        $params = [
            trim($datos['nombre'] ?? ''),
            trim($datos['usuario'] ?? ''),
            in_array($datos['rol'] ?? '', ['administrador', 'cajero']) ? $datos['rol'] : 'cajero',
            !empty($datos['activo']) ? 1 : 0,
            $id,
        ];
        $password = trim($datos['password'] ?? '');
        if ($password !== '') {
            $stmt = $this->pdo->prepare(
                'UPDATE usuarios SET nombre = ?, usuario = ?, password_hash = ?, rol = ?, activo = ? WHERE id = ?'
            );
            array_splice($params, 2, 0, [password_hash($password, PASSWORD_DEFAULT)]);
        } else {
            $stmt = $this->pdo->prepare(
                'UPDATE usuarios SET nombre = ?, usuario = ?, rol = ?, activo = ? WHERE id = ?'
            );
        }
        return $stmt->execute($params);
    }

    /** Elimina (desactiva) un usuario */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM usuarios WHERE id = ?');
        return $stmt->execute([$id]);
    }

    /** Verifica si el nombre de usuario ya existe (excluyendo un id) */
    public function usuarioExiste(string $usuario, ?int $excluirId = null): bool
    {
        $sql = 'SELECT 1 FROM usuarios WHERE usuario = ?';
        $params = [trim($usuario)];
        if ($excluirId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excluirId;
        }
        $stmt = $this->pdo->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);
        return (bool) $stmt->fetch();
    }
}
