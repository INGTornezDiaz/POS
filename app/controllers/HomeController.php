<?php
/**
 * Controlador principal - pantalla de login / bienvenida
 */

class HomeController
{
    public function index(): void
    {
        if ($this->isLoggedIn()) {
            $this->redirect(BASE_URL . '/dashboard');
            return;
        }
        require APP_PATH . '/views/home/index.php';
    }

    private function isLoggedIn(): bool
    {
        return !empty($_SESSION['usuario_id']);
    }

    private function redirect(string $url, int $code = 302): void
    {
        header('Location: ' . $url, true, $code);
        exit;
    }
}
