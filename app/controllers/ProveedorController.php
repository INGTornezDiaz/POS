<?php
/**
 * CRUD Proveedores - Notas.txt punto 10
 */

class ProveedorController
{
    private PDO $pdo;
    private Proveedor $model;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->model = new Proveedor($pdo);
    }

    public function index(): void
    {
        $proveedores = $this->model->todos();
        require APP_PATH . '/views/proveedores/index.php';
    }

    public function crear(): void
    {
        $proveedor = null;
        require APP_PATH . '/views/proveedores/form.php';
    }

    public function guardar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/proveedores');
            return;
        }
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre === '') {
            $_SESSION['error'] = 'El nombre es obligatorio.';
            $this->redirect(BASE_URL . '/proveedores/crear');
            return;
        }
        $this->model->crear($_POST);
        $_SESSION['mensaje'] = 'Proveedor guardado correctamente.';
        $this->redirect(BASE_URL . '/proveedores');
    }

    public function editar(int $id): void
    {
        $proveedor = $this->model->porId($id);
        if (!$proveedor) {
            $_SESSION['error'] = 'Proveedor no encontrado.';
            $this->redirect(BASE_URL . '/proveedores');
            return;
        }
        require APP_PATH . '/views/proveedores/form.php';
    }

    public function actualizar(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/proveedores');
            return;
        }
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre === '') {
            $_SESSION['error'] = 'El nombre es obligatorio.';
            $this->redirect(BASE_URL . '/proveedores/editar/' . $id);
            return;
        }
        $this->model->actualizar($id, $_POST);
        $_SESSION['mensaje'] = 'Proveedor actualizado correctamente.';
        $this->redirect(BASE_URL . '/proveedores');
    }

    public function eliminar(int $id): void
    {
        $this->model->eliminar($id);
        $_SESSION['mensaje'] = 'Proveedor eliminado.';
        $this->redirect(BASE_URL . '/proveedores');
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url, true, 302);
        exit;
    }
}
