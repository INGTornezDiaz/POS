<?php
/**
 * CRUD Empleados/Usuarios - solo administrador (Notas.txt 26, 27)
 */

class EmpleadoController
{
    private PDO $pdo;
    private User $model;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->model = new User($pdo);
    }

    private function requiereAdmin(): void
    {
        if (($_SESSION['usuario_rol'] ?? '') !== 'administrador') {
            $_SESSION['error'] = 'Solo el administrador puede gestionar empleados.';
            header('Location: ' . BASE_URL . '/dashboard', true, 302);
            exit;
        }
    }

    public function index(): void
    {
        $this->requiereAdmin();
        $empleados = $this->model->getAll();
        require APP_PATH . '/views/empleados/index.php';
    }

    public function crear(): void
    {
        $this->requiereAdmin();
        $empleado = null;
        require APP_PATH . '/views/empleados/form.php';
    }

    public function guardar(): void
    {
        $this->requiereAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/empleados');
            return;
        }
        verify_csrf();
        $nombre = trim($_POST['nombre'] ?? '');
        $usuario = trim($_POST['usuario'] ?? '');
        $password = trim($_POST['password'] ?? '');
        if ($nombre === '' || $usuario === '') {
            $_SESSION['error'] = 'Nombre y usuario son obligatorios.';
            $this->redirect(BASE_URL . '/empleados/crear');
            return;
        }
        if ($password === '') {
            $_SESSION['error'] = 'La contraseña es obligatoria.';
            $this->redirect(BASE_URL . '/empleados/crear');
            return;
        }
        if ($this->model->usuarioExiste($usuario)) {
            $_SESSION['error'] = 'Ese nombre de usuario ya está en uso.';
            $this->redirect(BASE_URL . '/empleados/crear');
            return;
        }
        try {
            $this->model->create($_POST);
            $_SESSION['mensaje'] = 'Empleado registrado correctamente.';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        $this->redirect(BASE_URL . '/empleados');
    }

    public function editar(int $id): void
    {
        $this->requiereAdmin();
        $empleado = $this->model->getById($id);
        if (!$empleado) {
            $_SESSION['error'] = 'Empleado no encontrado.';
            $this->redirect(BASE_URL . '/empleados');
            return;
        }
        require APP_PATH . '/views/empleados/form.php';
    }

    public function actualizar(int $id): void
    {
        $this->requiereAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/empleados');
            return;
        }
        verify_csrf();
        $nombre = trim($_POST['nombre'] ?? '');
        $usuario = trim($_POST['usuario'] ?? '');
        if ($nombre === '' || $usuario === '') {
            $_SESSION['error'] = 'Nombre y usuario son obligatorios.';
            $this->redirect(BASE_URL . '/empleados/editar/' . $id);
            return;
        }
        if ($this->model->usuarioExiste($usuario, $id)) {
            $_SESSION['error'] = 'Ese nombre de usuario ya está en uso.';
            $this->redirect(BASE_URL . '/empleados/editar/' . $id);
            return;
        }
        try {
            $this->model->update($id, $_POST);
            $_SESSION['mensaje'] = 'Empleado actualizado correctamente.';
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        $this->redirect(BASE_URL . '/empleados');
    }

    public function eliminar(int $id): void
    {
        $this->requiereAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/empleados');
            return;
        }
        verify_csrf();
        if ($id === (int) ($_SESSION['usuario_id'] ?? 0)) {
            $_SESSION['error'] = 'No puedes eliminar tu propio usuario.';
            $this->redirect(BASE_URL . '/empleados');
            return;
        }
        $this->model->delete($id);
        (new LogActividad($this->pdo))->registrar((int)($_SESSION['usuario_id'] ?? null), 'empleado_eliminar', 'usuarios', $id);
        $_SESSION['mensaje'] = 'Empleado eliminado.';
        $this->redirect(BASE_URL . '/empleados');
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url, true, 302);
        exit;
    }
}
