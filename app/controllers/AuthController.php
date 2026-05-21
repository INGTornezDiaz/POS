<?php
/**
 * Controlador de autenticación - login y logout
 */

class AuthController
{
    private PDO $pdo;
    private User $userModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/');
            return;
        }

        verify_csrf();

        $usuario  = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($usuario === '' || $password === '') {
            $_SESSION['login_error'] = 'Usuario y contraseña son obligatorios.';
            $this->redirect(BASE_URL . '/');
            return;
        }

        $log = new LogActividad($this->pdo);
        // Rate limit: 5 intentos fallidos por IP en 5 minutos
        if ($log->contarRecientesPorIp('login_failed', 300) >= 5) {
            $_SESSION['login_error'] = 'Demasiados intentos. Espera 5 minutos e intenta de nuevo.';
            $this->redirect(BASE_URL . '/');
            return;
        }

        $user = $this->userModel->authenticate($usuario, $password);

        if (!$user) {
            $_SESSION['login_error'] = 'Usuario o contraseña incorrectos.';
            $log->registrar(null, 'login_failed', 'usuarios', null, ['usuario' => (string)$usuario]);
            $this->redirect(BASE_URL . '/');
            return;
        }

        // Evita fijación de sesión
        session_regenerate_id(true);

        $_SESSION['usuario_id']   = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        $_SESSION['usuario_usuario'] = $user['usuario'] ?? '';
        $_SESSION['usuario_rol']  = $user['rol'];
        unset($_SESSION['login_error']);
        $log->registrar((int)$user['id'], 'login_success', 'usuarios', (int)$user['id']);
        $this->redirect(($user['rol'] ?? '') === 'administrador' ? (BASE_URL . '/dashboard') : (BASE_URL . '/ventas'));
    }

    public function logout(): void
    {
        $usuarioId = (int) ($_SESSION['usuario_id'] ?? 0);
        if ($usuarioId > 0) {
            (new LogActividad($this->pdo))->registrar($usuarioId, 'logout', 'usuarios', $usuarioId);
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        $this->redirect(BASE_URL . '/');
    }

    private function redirect(string $url, int $code = 302): void
    {
        header('Location: ' . $url, true, $code);
        exit;
    }
}
