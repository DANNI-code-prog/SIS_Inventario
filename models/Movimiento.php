<?php
require_once __DIR__ . '/../config/conexion.php';

class Movimiento {
    private $conn;

    public function __construct() {
        $db = new Conexion();
        $this->conn = $db->connect();
    }

    public function registrarMovimiento($datos) {
        try {
            $this->conn->beginTransaction();

            // Insertar el movimiento
            $sql = "INSERT INTO movimientos (producto_id, tipo, cantidad, motivo, usuario_id) 
                    VALUES (?, ?, ?, ?, ?)";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $datos['producto_id'],
                $datos['tipo'],
                $datos['cantidad'],
                $datos['motivo'],
                $datos['usuario_id']
            ]);

            // Actualizar el stock del producto
            $sqlUpdateStock = "UPDATE productos SET stock = stock + ? WHERE id = ?";
            $cantidad = ($datos['tipo'] === 'entrada') ? $datos['cantidad'] : -$datos['cantidad'];
            
            $stmtUpdate = $this->conn->prepare($sqlUpdateStock);
            $stmtUpdate->execute([$cantidad, $datos['producto_id']]);

            // Verificar stock después de la actualización
            $sqlCheckStock = "SELECT stock, stock_minimo FROM productos WHERE id = ?";
            $stmtCheck = $this->conn->prepare($sqlCheckStock);
            $stmtCheck->execute([$datos['producto_id']]);
            $producto = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($producto['stock'] < 0) {
                throw new Exception("El stock no puede ser negativo");
            }

            $this->conn->commit();

            return [
                'success' => true,
                'stock_actual' => $producto['stock'],
                'stock_bajo' => ($producto['stock'] <= $producto['stock_minimo'])
            ];
        } catch (Exception $e) {
            $this->conn->rollBack();
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function obtenerMovimientos($filtros = []) {
        try {
            $sql = "SELECT m.*, p.nombre as producto_nombre, p.codigo as producto_codigo,
                    u.nombre as usuario_nombre 
                    FROM movimientos m 
                    INNER JOIN productos p ON m.producto_id = p.id 
                    INNER JOIN usuarios u ON m.usuario_id = u.id 
                    WHERE 1=1";
            
            $params = [];

            if (!empty($filtros['fecha_inicio'])) {
                $sql .= " AND DATE(m.fecha) >= ?";
                $params[] = $filtros['fecha_inicio'];
            }

            if (!empty($filtros['fecha_fin'])) {
                $sql .= " AND DATE(m.fecha) <= ?";
                $params[] = $filtros['fecha_fin'];
            }

            if (!empty($filtros['tipo'])) {
                $sql .= " AND m.tipo = ?";
                $params[] = $filtros['tipo'];
            }

            if (!empty($filtros['producto_id'])) {
                $sql .= " AND m.producto_id = ?";
                $params[] = $filtros['producto_id'];
            }

            $sql .= " ORDER BY m.fecha DESC";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function obtenerResumenMovimientos($fecha_inicio, $fecha_fin) {
        try {
            $sql = "SELECT 
                    p.codigo,
                    p.nombre as producto,
                    p.stock as stock_actual,
                    COALESCE(SUM(CASE WHEN m.tipo = 'entrada' THEN m.cantidad ELSE 0 END), 0) as total_entradas,
                    COALESCE(SUM(CASE WHEN m.tipo = 'salida' THEN m.cantidad ELSE 0 END), 0) as total_salidas
                    FROM productos p
                    LEFT JOIN movimientos m ON p.id = m.producto_id 
                    AND DATE(m.fecha) BETWEEN ? AND ?
                    GROUP BY p.id, p.codigo, p.nombre, p.stock
                    ORDER BY p.nombre";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$fecha_inicio, $fecha_fin]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function exportarMovimientosCsv($filtros = []) {
        $movimientos = $this->obtenerMovimientos($filtros);
        
        if (isset($movimientos['error'])) {
            return $movimientos;
        }

        $output = fopen('php://temp', 'r+');
        
        // Encabezados CSV
        fputcsv($output, [
            'Fecha',
            'Tipo',
            'Producto',
            'Cantidad',
            'Motivo',
            'Usuario'
        ]);

        // Datos
        foreach ($movimientos as $movimiento) {
            fputcsv($output, [
                $movimiento['fecha'],
                ucfirst($movimiento['tipo']),
                $movimiento['producto_nombre'],
                $movimiento['cantidad'],
                $movimiento['motivo'],
                $movimiento['usuario_nombre']
            ]);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return [
            'success' => true,
            'data' => $csv
        ];
    }
}
?>