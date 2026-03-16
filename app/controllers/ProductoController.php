<?php
/**
 * CRUD Productos - Notas.txt 1-6, 8, 9 (agregar, editar, eliminar, buscar, código barras, inventario, precios, alertas)
 */

class ProductoController
{
    private PDO $pdo;
    private Producto $model;
    private Categoria $categoriaModel;
    private Proveedor $proveedorModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->model = new Producto($pdo);
        $this->categoriaModel = new Categoria($pdo);
        $this->proveedorModel = new Proveedor($pdo);
    }

    public function index(): void
    {
        $filtros = [
            'busqueda' => $_GET['q'] ?? '',
            'categoria_id' => $_GET['categoria_id'] ?? '',
            'bajo_stock' => isset($_GET['bajo_stock']),
        ];
        $productos = $this->model->todos($filtros);
        $categorias = $this->categoriaModel->todas(true);
        $bajoStock = $this->model->conBajoStock();
        require APP_PATH . '/views/productos/index.php';
    }

    public function crear(): void
    {
        $producto = null;
        $categorias = $this->categoriaModel->todas(true);
        $proveedores = $this->proveedorModel->todos(true);
        require APP_PATH . '/views/productos/form.php';
    }

    public function guardar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/productos');
            return;
        }
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre === '') {
            $_SESSION['error'] = 'El nombre del producto es obligatorio.';
            $this->redirect(BASE_URL . '/productos/crear');
            return;
        }
        $this->model->crear($_POST);
        $_SESSION['mensaje'] = 'Producto guardado correctamente.';
        $this->redirect(BASE_URL . '/productos');
    }

    public function editar(int $id): void
    {
        $producto = $this->model->porId($id);
        if (!$producto) {
            $_SESSION['error'] = 'Producto no encontrado.';
            $this->redirect(BASE_URL . '/productos');
            return;
        }
        $categorias = $this->categoriaModel->todas(true);
        $proveedores = $this->proveedorModel->todos(true);
        require APP_PATH . '/views/productos/form.php';
    }

    public function actualizar(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/productos');
            return;
        }
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre === '') {
            $_SESSION['error'] = 'El nombre del producto es obligatorio.';
            $this->redirect(BASE_URL . '/productos/editar/' . $id);
            return;
        }
        $this->model->actualizar($id, $_POST);
        $_SESSION['mensaje'] = 'Producto actualizado correctamente.';
        $this->redirect(BASE_URL . '/productos');
    }

    public function eliminar(int $id): void
    {
        $this->model->eliminar($id);
        $_SESSION['mensaje'] = 'Producto eliminado.';
        $this->redirect(BASE_URL . '/productos');
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url, true, 302);
        exit;
    }
}
