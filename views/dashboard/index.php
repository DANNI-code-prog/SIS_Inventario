<?php 
require_once '../../includes/header.php';
?>
<div class="dashboard-container">
    <header class="dashboard-header">
        <h1>Panel de Control</h1>
        <div class="quick-stats">
            <div class="stat-card" id="totalProductos">
                <div class="stat-icon">📦</div>
                <div class="stat-info">
                    <h3>Total Productos</h3>
                    <p class="stat-value">...</p>
                </div>
            </div>
            <div class="stat-card warning" id="stockBajo">
                <div class="stat-icon">⚠️</div>
                <div class="stat-info">
                    <h3>Stock Bajo</h3>
                    <p class="stat-value">...</p>
                </div>
            </div>
            <div class="stat-card danger" id="porVencer">
                <div class="stat-icon">⏰</div>
                <div class="stat-info">
                    <h3>Por Vencer</h3>
                    <p class="stat-value">...</p>
                </div>
            </div>
            <div class="stat-card info" id="valorInventario">
                <div class="stat-icon">💰</div>
                <div class="stat-info">
                    <h3>Valor Total</h3>
                    <p class="stat-value">...</p>
                </div>
            </div>
        </div>
    </header>

    <div class="dashboard-grid">
        <!-- Productos Críticos -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2>Productos Críticos</h2>
                <a href="../productos/index.php" class="btn-link">Ver Todos</a>
            </div>
            <div class="table-container">
                <table id="tablaCriticos">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Stock</th>
                            <th>Mínimo</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Se llenará dinámicamente -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Últimos Movimientos -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2>Últimos Movimientos</h2>
                <a href="../movimientos/index.php" class="btn-link">Ver Todos</a>
            </div>
            <div class="table-container">
                <table id="tablaMovimientos">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Se llenará dinámicamente -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Gráfico de Movimientos -->
        <div class="dashboard-card full-width">
            <div class="card-header">
                <h2>Movimientos del Mes</h2>
            </div>
            <div class="chart-container">
                <canvas id="graficoMovimientos"></canvas>
            </div>
        </div>

        <!-- Top Productos -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2>Productos Más Movidos</h2>
            </div>
            <div class="chart-container">
                <canvas id="graficoTopProductos"></canvas>
            </div>
        </div>

        <!-- Stock por Categoría -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2>Stock por Categoría</h2>
            </div>
            <div class="chart-container">
                <canvas id="graficoCategorias"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../../assets/js/modules/dashboard.js"></script>

<?php 
require_once '../../includes/footer.php';
?>