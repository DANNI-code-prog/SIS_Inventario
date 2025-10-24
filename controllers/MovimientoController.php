<?php
session_start();
require_once __DIR__ . '/../models/Movimiento.php';

class MovimientoController {
    private $movimiento;

    public function __construct() {
        $this->movimiento = new Movimiento();
    }

    public function registrarMovimiento($datos) {
        if (!isset($_SESSION['usuario']['id'])) {
            return [
                'success' => false,
                'message' => 'Usuario no autenticado'
            ];
        }

        if (empty($datos['producto_id']) || empty($datos['tipo']) || empty($datos['cantidad'])) {
            return [
                'success' => false,
                'message' => 'Faltan datos requeridos'
            ];
        }

        $datos['usuario_id'] = $_SESSION['usuario']['id'];
        return $this->movimiento->registrarMovimiento($datos);
    }

    public function obtenerMovimientos($filtros = []) {
        return $this->movimiento->obtenerMovimientos($filtros);
    }

    public function obtenerResumen($fecha_inicio, $fecha_fin) {
        return $this->movimiento->obtenerResumenMovimientos($fecha_inicio, $fecha_fin);
    }

    public function exportarCsv($filtros = []) {
        $resultado = $this->movimiento->exportarMovimientosCsv($filtros);
        
        if ($resultado['success']) {
            $filename = 'movimientos_' . date('Y-m-d_His') . '.csv';
            
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=' . $filename);
            
            echo $resultado['data'];
            exit();
        }
        
        return $resultado;
    }
}

// Manejo de solicitudes AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'No autorizado']);
        exit;
    }

    $controller = new MovimientoController();
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    $response = ['success' => false, 'message' => 'Acción no válida'];

    switch ($action) {
        case 'registrar':
            $response = $controller->registrarMovimiento($_POST);
            break;

        case 'listar':
            $filtros = [
                'fecha_inicio' => $_GET['fecha_inicio'] ?? null,
                'fecha_fin' => $_GET['fecha_fin'] ?? null,
                'tipo' => $_GET['tipo'] ?? null,
                'producto_id' => $_GET['producto_id'] ?? null
            ];
            $response = $controller->obtenerMovimientos($filtros);
            break;

        case 'resumen':
            $fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
            $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');
            $response = $controller->obtenerResumen($fecha_inicio, $fecha_fin);
            break;

        case 'exportar':
            $filtros = [
                'fecha_inicio' => $_GET['fecha_inicio'] ?? null,
                'fecha_fin' => $_GET['fecha_fin'] ?? null,
                'tipo' => $_GET['tipo'] ?? null,
                'producto_id' => $_GET['producto_id'] ?? null
            ];
            $controller->exportarCsv($filtros);
            exit;
            break;
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}
?>