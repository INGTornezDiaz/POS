<?php
/**
 * Panel de ventas - listado de productos y carrito (Notas.txt 11-15)
 */

class VentaController
{
    private PDO $pdo;
    private Producto $productoModel;
    private Venta $ventaModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->productoModel = new Producto($pdo);
        $this->ventaModel = new Venta($pdo);
    }

    public function index(): void
    {
        $filtros = [
            'busqueda' => $_GET['q'] ?? '',
            'categoria_id' => $_GET['categoria_id'] ?? '',
        ];
        $productos = $this->productoModel->todos($filtros);
        $categorias = (new Categoria($this->pdo))->todas(true);
        $carrito = $_SESSION['carrito'] ?? [];
        require APP_PATH . '/views/ventas/index.php';
    }

    public function agregar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/ventas', true, 302);
            exit;
        }
        $productoId = (int) ($_POST['producto_id'] ?? 0);
        $cantidad = (float) ($_POST['cantidad'] ?? 1);
        if ($productoId <= 0 || $cantidad <= 0) {
            $_SESSION['error'] = 'Datos inválidos.';
            header('Location: ' . BASE_URL . '/ventas', true, 302);
            exit;
        }
        $producto = $this->productoModel->porId($productoId);
        if (!$producto || !$producto['activo']) {
            $_SESSION['error'] = 'Producto no encontrado o inactivo.';
            header('Location: ' . BASE_URL . '/ventas', true, 302);
            exit;
        }
        if ($producto['stock_actual'] < $cantidad) {
            $_SESSION['error'] = 'No hay stock suficiente para ' . $producto['nombre'];
            header('Location: ' . BASE_URL . '/ventas', true, 302);
            exit;
        }
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
        $key = 'p' . $productoId;
        if (isset($_SESSION['carrito'][$key])) {
            $_SESSION['carrito'][$key]['cantidad'] += $cantidad;
        } else {
            $_SESSION['carrito'][$key] = [
                'producto_id' => $productoId,
                'nombre' => $producto['nombre'],
                'codigo_barras' => $producto['codigo_barras'],
                'precio_unitario' => (float) $producto['precio_venta'],
                'cantidad' => $cantidad,
                'descuento' => 0,
            ];
        }
        if ($_SESSION['carrito'][$key]['cantidad'] > $producto['stock_actual']) {
            $_SESSION['carrito'][$key]['cantidad'] = $producto['stock_actual'];
        }
        $_SESSION['mensaje'] = 'Producto añadido al carrito.';
        header('Location: ' . BASE_URL . '/ventas', true, 302);
        exit;
    }

    public function quitar(int $productoId): void
    {
        $key = 'p' . $productoId;
        if (isset($_SESSION['carrito'][$key])) {
            unset($_SESSION['carrito'][$key]);
        }
        header('Location: ' . BASE_URL . '/ventas', true, 302);
        exit;
    }

    public function vaciar(): void
    {
        $_SESSION['carrito'] = [];
        $_SESSION['mensaje'] = 'Carrito vaciado.';
        header('Location: ' . BASE_URL . '/ventas', true, 302);
        exit;
    }

    public function guardar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/ventas', true, 302);
            exit;
        }
        $carrito = $_SESSION['carrito'] ?? [];
        if (empty($carrito)) {
            $_SESSION['error'] = 'El carrito está vacío.';
            header('Location: ' . BASE_URL . '/ventas', true, 302);
            exit;
        }
        $usuarioId = (int) ($_SESSION['usuario_id'] ?? 0);
        if ($usuarioId <= 0) {
            header('Location: ' . BASE_URL . '/', true, 302);
            exit;
        }
        $descuentoTotal = (float) ($_POST['descuento_total'] ?? 0);
        $items = [];
        foreach ($carrito as $item) {
            $items[] = [
                'producto_id' => (int) $item['producto_id'],
                'cantidad' => (float) $item['cantidad'],
                'precio_unitario' => (float) $item['precio_unitario'],
                'descuento' => (float) ($item['descuento'] ?? 0),
            ];
        }
        try {
            $ventaId = $this->ventaModel->registrar($usuarioId, $items, $descuentoTotal);
            $_SESSION['carrito'] = [];
            $_SESSION['mensaje'] = 'Venta registrada correctamente. Ticket #' . $ventaId;
            header('Location: ' . BASE_URL . '/ventas', true, 302);
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al registrar la venta: ' . $e->getMessage();
            header('Location: ' . BASE_URL . '/ventas', true, 302);
        }
        exit;
    }
}
