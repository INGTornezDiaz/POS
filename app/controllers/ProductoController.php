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
        $categoriaNombre = '';
        $proveedores = $this->proveedorModel->todos(true);
        require APP_PATH . '/views/productos/form.php';
    }

    private function reglasCategoriasAuto(): array
    {
        $config = require BASE_PATH . '/config/app.php';
        return $config['categoria_auto_reglas'] ?? [];
    }

    private function normalizarTexto(string $s): string
    {
        $s = mb_strtolower(trim($s), 'UTF-8');
        // Normalización básica para coincidir "café" vs "cafe"
        $reemplazos = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        ];
        return strtr($s, $reemplazos);
    }

    private function inferirCategoriaPorNombreProducto(string $nombreProducto): string
    {
        $nombre = $this->normalizarTexto($nombreProducto);
        if ($nombre === '') {
            return '';
        }
        foreach ($this->reglasCategoriasAuto() as $categoria => $keywords) {
            foreach ((array) $keywords as $kw) {
                $kwN = $this->normalizarTexto((string) $kw);
                if ($kwN !== '' && str_contains($nombre, $kwN)) {
                    return (string) $categoria;
                }
            }
        }
        return '';
    }

    private function resolverCategoriaId(array $data): array
    {
        $categoriaNombre = trim((string) ($data['categoria_nombre'] ?? ''));
        if ($categoriaNombre === '') {
            // Si no se especifica manualmente, intenta inferir por el nombre del producto
            $inferida = $this->inferirCategoriaPorNombreProducto((string) ($data['nombre'] ?? ''));
            if ($inferida !== '') {
                $categoriaNombre = $inferida;
            } else {
                return $data;
            }
        }

        $cat = $this->categoriaModel->porNombre($categoriaNombre);
        if ($cat) {
            $data['categoria_id'] = (int) $cat['id'];
            return $data;
        }

        $data['categoria_id'] = $this->categoriaModel->crearPorNombre($categoriaNombre);
        return $data;
    }

    public function guardar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/productos');
            return;
        }
        verify_csrf();
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre === '') {
            $_SESSION['error'] = 'El nombre del producto es obligatorio.';
            $this->redirect(BASE_URL . '/productos/crear');
            return;
        }
        $data = $this->resolverCategoriaId($_POST);
        $this->model->crear($data);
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
        $categoriaNombre = '';
        if (!empty($producto['categoria_id'])) {
            $cat = $this->categoriaModel->porId((int) $producto['categoria_id']);
            $categoriaNombre = $cat['nombre'] ?? '';
        }
        if ($categoriaNombre === '') {
            $categoriaNombre = $this->inferirCategoriaPorNombreProducto((string) ($producto['nombre'] ?? ''));
        }
        $proveedores = $this->proveedorModel->todos(true);
        require APP_PATH . '/views/productos/form.php';
    }

    public function actualizar(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/productos');
            return;
        }
        verify_csrf();
        $nombre = trim($_POST['nombre'] ?? '');
        if ($nombre === '') {
            $_SESSION['error'] = 'El nombre del producto es obligatorio.';
            $this->redirect(BASE_URL . '/productos/editar/' . $id);
            return;
        }
        $data = $this->resolverCategoriaId($_POST);
        $this->model->actualizar($id, $data);
        $_SESSION['mensaje'] = 'Producto actualizado correctamente.';
        $this->redirect(BASE_URL . '/productos');
    }

    public function eliminar(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(BASE_URL . '/productos');
            return;
        }
        verify_csrf();
        $this->model->eliminar($id);
        (new LogActividad($this->pdo))->registrar((int)($_SESSION['usuario_id'] ?? null), 'producto_eliminar', 'productos', $id);
        $_SESSION['mensaje'] = 'Producto eliminado.';
        $this->redirect(BASE_URL . '/productos');
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url, true, 302);
        exit;
    }
}
