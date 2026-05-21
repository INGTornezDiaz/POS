<?php
/**
 * Modelo LogActividad - auditoría de acciones del sistema
 */

class LogActividad
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function registrar(?int $usuarioId, string $accion, ?string $tabla = null, ?int $registroId = null, array $detalles = []): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $json = !empty($detalles) ? json_encode($detalles, JSON_UNESCAPED_UNICODE) : null;
        $stmt = $this->pdo->prepare(
            'INSERT INTO log_actividad (usuario_id, accion, tabla_afectada, registro_id, detalles, ip) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $usuarioId,
            $accion,
            $tabla,
            $registroId,
            $json,
            $ip,
        ]);
    }

    /**
     * Cuenta eventos recientes por IP y acción (para rate limit).
     * $seconds: ventana hacia atrás.
     */
    public function contarRecientesPorIp(string $accion, int $seconds = 300): int
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        if ($ip === '') {
            return 0;
        }
        $seconds = max(10, min(86400, $seconds));
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) AS c
             FROM log_actividad
             WHERE accion = ?
               AND ip = ?
               AND fecha_hora >= (NOW() - INTERVAL ? SECOND)'
        );
        $stmt->execute([$accion, $ip, $seconds]);
        $row = $stmt->fetch();
        return (int)($row['c'] ?? 0);
    }
}

