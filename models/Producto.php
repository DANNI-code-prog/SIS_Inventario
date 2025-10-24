<?php
require_once __DIR__ . '/../config/conexion.php';

class Producto {
    private $conn;

    public function __construct() {
        $db = new Conexion();
        $this->conn = $db->connect();
    }

    public function obtenerTodos($filtros = []) {
        try {
            $sql = "SELECT p.*, c.nombre as categoria_nombre, pr.nombre as proveedor_nombre 
                   FROM productos p 
                   LEFT JOIN categorias c ON p.categoria_id = c.id 
                   LEFT JOIN proveedores pr ON p.proveedor_id = pr.id 
                   WHERE 1=1";
            
            $params = [];

            if (!empty($filtros['categoria'])) {
                $sql .= " AND p.categoria_id = ?";
                $params[] = $filtros['categoria'];
            }

            if (!empty($filtros['estado'])) {
                $sql .= " AND p.estado = ?";
                $params[] = $filtros['estado'];
            }

            if (!empty($filtros['stock_bajo'])) {
                $sql .= " AND p.stock <= p.stock_minimo";
            }

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function crear($datos) {
        try {
            $sql = "INSERT INTO productos (codigo, nombre, descripcion, categoria_id, 
                    proveedor_id, stock, stock_minimo, precio_compra, precio_venta, 
                    fecha_vencimiento, estado) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $datos['codigo'],
                $datos['nombre'],
                $datos['descripcion'],
                $datos['categoria_id'],
                $datos['proveedor_id'],
                $datos['stock'],
                $datos['stock_minimo'],
                $datos['precio_compra'],
                $datos['precio_venta'],
                $datos['fecha_vencimiento'],
                $datos['estado']
            ]);

            return [
                'success' => true,
                'id' => $this->conn->lastInsertId()
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function obtenerPorId($id) {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM productos WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function actualizar($id, $datos) {
        try {
            $sql = "UPDATE productos SET 
                    codigo = ?, 
                    nombre = ?, 
                    descripcion = ?, 
                    categoria_id = ?, 
                    proveedor_id = ?, 
                    stock_minimo = ?, 
                    precio_compra = ?, 
                    precio_venta = ?, 
                    fecha_vencimiento = ?, 
                    estado = ? 
                    WHERE id = ?";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $datos['codigo'],
                $datos['nombre'],
                $datos['descripcion'],
                $datos['categoria_id'],
                $datos['proveedor_id'],
                $datos['stock_minimo'],
                $datos['precio_compra'],
                $datos['precio_venta'],
                $datos['fecha_vencimiento'],
                $datos['estado'],
                $id
            ]);

            return ['success' => true];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function eliminar($id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM productos WHERE id = ?");
            $stmt->execute([$id]);
            return ['success' => true];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    public function verificarStock() {
        try {
            $sql = "SELECT * FROM productos WHERE stock <= stock_minimo OR 
                    (fecha_vencimiento IS NOT NULL AND fecha_vencimiento <= DATE_ADD(CURRENT_DATE, INTERVAL 30 DAY))";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['error' => $e->getMessage()];
        }
    }
}
?>