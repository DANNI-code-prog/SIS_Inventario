<?php
require_once __DIR__ . '/../config/conexion.php';

class Usuario {
    private $conn;

    public function __construct() {
        $db = new Conexion();
        $this->conn = $db->connect();
    }

    public function login($usuario, $password) {
        try {
            $query = "SELECT id, nombre, usuario, password, rol FROM usuarios WHERE usuario = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$usuario]);

            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if (password_verify($password, $row['password'])) {
                    // Actualizar último acceso
                    $this->actualizarUltimoAcceso($row['id']);
                    
                    return [
                        'success' => true,
                        'usuario' => [
                            'id' => $row['id'],
                            'nombre' => $row['nombre'],
                            'rol' => $row['rol']
                        ]
                    ];
                }
            }

            return [
                'success' => false,
                'message' => 'Usuario o contraseña incorrectos'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Error en la base de datos: ' . $e->getMessage()
            ];
        }
    }

    private function actualizarUltimoAcceso($userId) {
        $query = "UPDATE usuarios SET ultimo_acceso = CURRENT_TIMESTAMP WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$userId]);
    }
}
?>