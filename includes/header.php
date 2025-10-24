<?php
if (!isset($_SESSION)) {
    session_start();
}
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header('Location: ' . (strpos($_SERVER['PHP_SELF'], '/views/') !== false ? '../../' : '') . 'index.php');
    exit;
}

// Determinar la ruta base para los assets
$basePath = strpos($_SERVER['PHP_SELF'], '/views/') !== false ? '../../' : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Inventario - Clínica Veterinaria</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/style.css">
</head>
<body>
    <nav class="main-nav">
        <div class="nav-brand">
            <a href="<?php echo $basePath; ?>views/dashboard/index.php">
                <h1>SisVet</h1>
            </a>
        </div>
        <ul class="nav-menu">
            <li>
                <a href="<?php echo $basePath; ?>views/dashboard/index.php" class="nav-link">
                    <i class="nav-icon">📊</i> Dashboard
                </a>
            </li>
            <li>
                <a href="<?php echo $basePath; ?>views/productos/index.php" class="nav-link">
                    <i class="nav-icon">📦</i> Productos
                </a>
            </li>
            <li>
                <a href="<?php echo $basePath; ?>views/movimientos/index.php" class="nav-link">
                    <i class="nav-icon">🔄</i> Movimientos
                </a>
            </li>
            <li>
                <a href="<?php echo $basePath; ?>views/reportes/index.php" class="nav-link">
                    <i class="nav-icon">📈</i> Reportes
                </a>
            </li>
        </ul>
        <div class="nav-user">
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?></span>
            <button onclick="logout()" class="btn-secondary">Cerrar Sesión</button>
        </div>
    </nav>
    <div class="main-container">