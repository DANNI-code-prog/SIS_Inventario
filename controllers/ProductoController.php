<?php
session_start();
require_once __DIR__ . '/../models/Producto.php';

class ProductoController {
    private $producto;

    public function __construct() {
        $this->producto = new Producto();
    }

    public function index($filtros = []) {
        return $this->producto->obtenerTodos($filtros);
    }

    public function crear($datos) {
        // Validaciones básicas
        if (empty($datos['codigo']) || empty($datos['nombre'])) {
            return [
                'success' => false,
                'message' => 'El código y nombre son obligatorios'
            ];
        }

        return $this->producto->crear($datos);
    }

    public function obtener($id) {
        return $this->producto->obtenerPorId($id);
    }

    public function actualizar($id, $datos) {
        if (empty($datos['codigo']) || empty($datos['nombre'])) {
            return [
                'success' => false,
                'message' => 'El código y nombre son obligatorios'
            ];
        }

        return $this->producto->actualizar($id, $datos);
    }

    public function eliminar($id) {
        return $this->producto->eliminar($id);
    }

    public function verificarStock() {
        return $this->producto->verificarStock();
    }
}

// Manejo de solicitudes AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'No autorizado']);
        exit;
    }

    $controller = new ProductoController();
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    $response = ['success' => false, 'message' => 'Acción no válida'];

    switch ($action) {
        case 'listar':
            $filtros = [
                'categoria' => $_GET['categoria'] ?? null,
                'estado' => $_GET['estado'] ?? null,
                'stock_bajo' => isset($_GET['stock_bajo'])
            ];
            $response = $controller->index($filtros);
            break;

        case 'crear':
            $response = $controller->crear($_POST);
            break;

        case 'obtener':
            $id = $_GET['id'] ?? null;
            if ($id) {
                $response = $controller->obtener($id);
            }
            break;

        case 'actualizar':
            $id = $_POST['id'] ?? null;
            if ($id) {
                $response = $controller->actualizar($id, $_POST);
            }
            break;

        case 'eliminar':
            $id = $_POST['id'] ?? null;
            if ($id) {
                $response = $controller->eliminar($id);
            }
            break;

        case 'verificar_stock':
            $response = $controller->verificarStock();
            break;
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}
?>