<?php
/**
 * CRUD Categorías - Notas.txt punto 7
 */

class CategoriaController
{
    private PDO $pdo;
    private Categoria $model;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->model = new Categoria($pdo);
    }

    public function index(): void
    {
        $categorias = $this->model->todas();
        require APP_PATH . '/views/categorias/index.php';
    }

    public function crear(): void
    {
        $categoria = null;
        require APP_PATH . '/views/categorias/form.php';
    }

    public function guardar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/categorias');
            return;
        }
        verify_csrf();
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre === '') {
            $_SESSION['error'] = 'El nombre es obligatorio.';
            $this->redirect(BASE_URL . '/categorias/crear');
            return;
        }
        $this->model->crear($_POST);
        $_SESSION['mensaje'] = 'Categoría guardada correctamente.';
        $this->redirect(BASE_URL . '/categorias');
    }

    public function editar(int $id): void
    {
        $categoria = $this->model->porId($id);
        if (!$categoria) {
            $_SESSION['error'] = 'Categoría no encontrada.';
            $this->redirect(BASE_URL . '/categorias');
            return;
        }
        require APP_PATH . '/views/categorias/form.php';
    }

    public function actualizar(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/categorias');
            return;
        }
        verify_csrf();
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre === '') {
            $_SESSION['error'] = 'El nombre es obligatorio.';
            $this->redirect(BASE_URL . '/categorias/editar/' . $id);
            return;
        }
        $this->model->actualizar($id, $_POST);
        $_SESSION['mensaje'] = 'Categoría actualizada correctamente.';
        $this->redirect(BASE_URL . '/categorias');
    }

    public function eliminar(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/categorias');
            return;
        }
        verify_csrf();
        $this->model->eliminar($id);
        (new LogActividad($this->pdo))->registrar((int)($_SESSION['usuario_id'] ?? null), 'categoria_eliminar', 'categorias', $id);
        $_SESSION['mensaje'] = 'Categoría eliminada.';
        $this->redirect(BASE_URL . '/categorias');
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url, true, 302);
        exit;
    }
}
