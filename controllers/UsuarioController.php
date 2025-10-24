<?php
session_start();
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {
    private $usuario;

    public function __construct() {
        $this->usuario = new Usuario();
    }

    public function login($usuario, $password) {
        $resultado = $this->usuario->login($usuario, $password);
        
        if ($resultado['success']) {
            $_SESSION['usuario'] = $resultado['usuario'];
            $_SESSION['loggedin'] = true;
        }

        return $resultado;
    }

    public function logout() {
        session_destroy();
        return ['success' => true];
    }
}

// Manejo de solicitudes POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new UsuarioController();
    $action = $_POST['action'] ?? '';
    $response = ['success' => false, 'message' => 'Acción no válida'];

    switch ($action) {
        case 'login':
            if (isset($_POST['usuario']) && isset($_POST['password'])) {
                $response = $controller->login($_POST['usuario'], $_POST['password']);
            } else {
                $response = ['success' => false, 'message' => 'Datos incompletos'];
            }
            break;

        case 'logout':
            $response = $controller->logout();
            break;
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}
?>