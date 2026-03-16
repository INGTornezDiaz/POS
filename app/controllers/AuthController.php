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

        $usuario  = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($usuario === '' || $password === '') {
            $_SESSION['login_error'] = 'Usuario y contraseña son obligatorios.';
            $this->redirect(BASE_URL . '/');
            return;
        }

        $user = $this->userModel->authenticate($usuario, $password);

        if (!$user) {
            $_SESSION['login_error'] = 'Usuario o contraseña incorrectos.';
            $this->redirect(BASE_URL . '/');
            return;
        }

        $_SESSION['usuario_id']   = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        $_SESSION['usuario_rol']  = $user['rol'];
        unset($_SESSION['login_error']);
        $this->redirect(BASE_URL . '/dashboard');
    }

    public function logout(): void
    {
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
