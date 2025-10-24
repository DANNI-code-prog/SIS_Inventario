<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Inventario - Clínica Veterinaria</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <h2>Iniciar Sesión</h2>
            <form id="loginForm" action="controllers/UsuarioController.php" method="POST">
                <div class="form-group">
                    <label for="usuario">Usuario:</label>
                    <input type="text" id="usuario" name="usuario" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <input type="hidden" name="action" value="login">
                <button type="submit" class="btn-primary">Ingresar</button>
            </form>
            <div id="mensajeError" class="error-message"></div>
        </div>
    </div>
    <script src="assets/js/modules/usuarios.js"></script>
</body>
</html>