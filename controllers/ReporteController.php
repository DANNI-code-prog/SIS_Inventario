<?php
session_start();
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/Movimiento.php';

class ReporteController {
    private $producto;
    private $movimiento;

    public function __construct() {
        $this->producto = new Producto();
        $this->movimiento = new Movimiento();
    }

    public function resumenGeneral() {
        try {
            $sql = "SELECT 
                    (SELECT COUNT(*) FROM productos) as total_productos,
                    (SELECT COUNT(*) FROM productos WHERE stock <= stock_minimo) as productos_bajos,
                    (SELECT COUNT(*) FROM productos WHERE fecha_vencimiento <= DATE_ADD(CURRENT_DATE, INTERVAL 30 DAY)) as productos_por_vencer";

            $db = new Conexion();
            $conn = $db->connect();
            $stmt = $conn->query($sql);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function reporteCategoria() {
        try {
            $sql = "SELECT 
                    c.nombre,
                    COUNT(p.id) as total_productos,
                    SUM(p.stock * p.precio_venta) as valor_total,
                    SUM(CASE WHEN p.stock <= p.stock_minimo THEN 1 ELSE 0 END) as stock_bajo
                    FROM categorias c
                    LEFT JOIN productos p ON c.id = p.categoria_id
                    GROUP BY c.id, c.nombre
                    ORDER BY c.nombre";

            $db = new Conexion();
            $conn = $db->connect();
            $stmt = $conn->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function reporteMovimientos($fecha_inicio, $fecha_fin) {
        try {
            // Movimientos diarios
            $sqlDiario = "SELECT 
                        DATE(fecha) as fecha,
                        SUM(CASE WHEN tipo = 'entrada' THEN cantidad ELSE 0 END) as entradas,
                        SUM(CASE WHEN tipo = 'salida' THEN cantidad ELSE 0 END) as salidas
                        FROM movimientos
                        WHERE fecha BETWEEN ? AND ?
                        GROUP BY DATE(fecha)
                        ORDER BY fecha";

            // Top productos más movidos
            $sqlTop = "SELECT 
                    p.nombre as producto,
                    SUM(m.cantidad) as total_movimientos
                    FROM movimientos m
                    JOIN productos p ON m.producto_id = p.id
                    WHERE m.fecha BETWEEN ? AND ?
                    GROUP BY m.producto_id, p.nombre
                    ORDER BY total_movimientos DESC
                    LIMIT 5";

            $db = new Conexion();
            $conn = $db->connect();
            
            $stmtDiario = $conn->prepare($sqlDiario);
            $stmtDiario->execute([$fecha_inicio, $fecha_fin]);
            $movimientos_diarios = $stmtDiario->fetchAll(PDO::FETCH_ASSOC);

            $stmtTop = $conn->prepare($sqlTop);
            $stmtTop->execute([$fecha_inicio, $fecha_fin]);
            $top_productos = $stmtTop->fetchAll(PDO::FETCH_ASSOC);

            return [
                'movimientos_diarios' => $movimientos_diarios,
                'top_productos' => $top_productos
            ];
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function valoracionInventario() {
        try {
            $sql = "SELECT 
                    c.nombre as categoria,
                    SUM(p.stock * p.precio_venta) as valor_total
                    FROM categorias c
                    LEFT JOIN productos p ON c.id = p.categoria_id
                    GROUP BY c.id, c.nombre
                    ORDER BY valor_total DESC";

            $db = new Conexion();
            $conn = $db->connect();
            $stmt = $conn->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function productosCriticos() {
        try {
            $sql = "SELECT 
                    nombre, 
                    stock, 
                    stock_minimo,
                    CASE 
                        WHEN fecha_vencimiento <= DATE_ADD(CURRENT_DATE, INTERVAL 30 DAY) THEN 1 
                        ELSE 0 
                    END as por_vencer
                    FROM productos
                    WHERE stock <= stock_minimo 
                    OR fecha_vencimiento <= DATE_ADD(CURRENT_DATE, INTERVAL 30 DAY)
                    ORDER BY stock ASC, fecha_vencimiento ASC";

            $db = new Conexion();
            $conn = $db->connect();
            $stmt = $conn->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    // Funciones de exportación
    private function exportarCsv($data, $headers) {
        $output = fopen('php://temp', 'r+');
        
        // UTF-8 BOM para Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Encabezados
        fputcsv($output, $headers);
        
        // Datos
        foreach ($data as $row) {
            fputcsv($output, $row);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }

    public function exportarReporteCategoria() {
        $data = $this->reporteCategoria();
        $headers = ['Categoría', 'Total Productos', 'Valor Total', 'Productos en Stock Bajo'];
        
        $rows = array_map(function($item) {
            return [
                $item['nombre'],
                $item['total_productos'],
                number_format($item['valor_total'], 2),
                $item['stock_bajo']
            ];
        }, $data);

        return $this->exportarCsv($rows, $headers);
    }

    public function exportarReporteMovimientos($fecha_inicio, $fecha_fin) {
        $data = $this->reporteMovimientos($fecha_inicio, $fecha_fin);
        $headers = ['Fecha', 'Entradas', 'Salidas'];
        
        $rows = array_map(function($item) {
            return [
                $item['fecha'],
                $item['entradas'],
                $item['salidas']
            ];
        }, $data['movimientos_diarios']);

        return $this->exportarCsv($rows, $headers);
    }

    public function exportarValoracion() {
        $data = $this->valoracionInventario();
        $headers = ['Categoría', 'Valor en Stock', '% del Total'];
        
        $total = array_sum(array_column($data, 'valor_total'));
        
        $rows = array_map(function($item) use ($total) {
            $porcentaje = ($item['valor_total'] / $total) * 100;
            return [
                $item['categoria'],
                number_format($item['valor_total'], 2),
                number_format($porcentaje, 2) . '%'
            ];
        }, $data);

        return $this->exportarCsv($rows, $headers);
    }

    public function exportarCriticos() {
        $data = $this->productosCriticos();
        $headers = ['Producto', 'Stock Actual', 'Stock Mínimo', 'Estado'];
        
        $rows = array_map(function($item) {
            $estado = 'NORMAL';
            if ($item['stock'] === 0) {
                $estado = 'AGOTADO';
            } elseif ($item['stock'] <= $item['stock_minimo']) {
                $estado = 'STOCK CRÍTICO';
            } elseif ($item['por_vencer']) {
                $estado = 'POR VENCER';
            }

            return [
                $item['nombre'],
                $item['stock'],
                $item['stock_minimo'],
                $estado
            ];
        }, $data);

        return $this->exportarCsv($rows, $headers);
    }
}

// Manejo de solicitudes AJAX
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'No autorizado']);
        exit;
    }

    $controller = new ReporteController();
    $action = $_GET['action'] ?? '';
    $response = ['success' => false, 'message' => 'Acción no válida'];

    switch ($action) {
        case 'resumen_general':
            $response = $controller->resumenGeneral();
            break;

        case 'reporte_categoria':
            $response = $controller->reporteCategoria();
            break;

        case 'reporte_movimientos':
            $fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
            $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');
            $response = $controller->reporteMovimientos($fecha_inicio, $fecha_fin);
            break;

        case 'valoracion_inventario':
            $response = $controller->valoracionInventario();
            break;

        case 'productos_criticos':
            $response = $controller->productosCriticos();
            break;

        case 'exportar_categoria':
            $csv = $controller->exportarReporteCategoria();
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=reporte_categoria.csv');
            echo $csv;
            exit;

        case 'exportar_movimientos':
            $fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
            $fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-d');
            $csv = $controller->exportarReporteMovimientos($fecha_inicio, $fecha_fin);
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=reporte_movimientos.csv');
            echo $csv;
            exit;

        case 'exportar_valoracion':
            $csv = $controller->exportarValoracion();
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=valoracion_inventario.csv');
            echo $csv;
            exit;

        case 'exportar_criticos':
            $csv = $controller->exportarCriticos();
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=productos_criticos.csv');
            echo $csv;
            exit;
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}
?>