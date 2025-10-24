<?php 
require_once '../../includes/header.php';
?>
        <header class="main-header">
            <h1>Reportes del Sistema</h1>
            <div class="user-info">
                Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?>
                <button onclick="logout()" class="btn-secondary">Cerrar Sesión</button>
            </div>
        </header>

        <div class="report-grid">
            <!-- Resumen General -->
            <div class="report-card">
                <h2>Resumen General</h2>
                <div class="summary-stats" id="resumenGeneral">
                    <div class="stat-item">
                        <span class="stat-label">Total Productos</span>
                        <span class="stat-value" id="totalProductos">...</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Productos Bajos</span>
                        <span class="stat-value warning" id="productosBajos">...</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Por Vencer</span>
                        <span class="stat-value danger" id="productosPorVencer">...</span>
                    </div>
                </div>
            </div>

            <!-- Reporte por Categorías -->
            <div class="report-card">
                <h2>Productos por Categoría</h2>
                <div class="filters-section">
                    <button onclick="exportarReporteCategoria()" class="btn-success">Exportar CSV</button>
                </div>
                <div class="table-container">
                    <table id="tablaCategoria">
                        <thead>
                            <tr>
                                <th>Categoría</th>
                                <th>Total Productos</th>
                                <th>Valor Total</th>
                                <th>Stock Bajo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Datos dinámicos -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Reporte de Movimientos -->
            <div class="report-card full-width">
                <h2>Análisis de Movimientos</h2>
                <div class="filters-section">
                    <div class="filter-group">
                        <div class="form-group">
                            <label for="fechaInicio">Desde:</label>
                            <input type="date" id="fechaInicio">
                        </div>
                        <div class="form-group">
                            <label for="fechaFin">Hasta:</label>
                            <input type="date" id="fechaFin">
                        </div>
                        <button onclick="cargarReporteMovimientos()" class="btn-primary">Generar</button>
                        <button onclick="exportarReporteMovimientos()" class="btn-success">Exportar CSV</button>
                    </div>
                </div>
                <div class="stats-container">
                    <div class="stat-box">
                        <h3>Entradas vs Salidas</h3>
                        <canvas id="graficoMovimientos"></canvas>
                    </div>
                    <div class="stat-box">
                        <h3>Productos Más Movidos</h3>
                        <canvas id="graficoTopProductos"></canvas>
                    </div>
                </div>
            </div>

            <!-- Reporte de Valoración de Inventario -->
            <div class="report-card">
                <h2>Valoración de Inventario</h2>
                <div class="filters-section">
                    <button onclick="exportarValoracion()" class="btn-success">Exportar CSV</button>
                </div>
                <div class="table-container">
                    <table id="tablaValoracion">
                        <thead>
                            <tr>
                                <th>Categoría</th>
                                <th>Valor en Stock</th>
                                <th>% del Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Datos dinámicos -->
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total General</th>
                                <th id="valorTotal">$0.00</th>
                                <th>100%</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Reporte de Productos Críticos -->
            <div class="report-card">
                <h2>Productos Críticos</h2>
                <div class="filters-section">
                    <button onclick="exportarCriticos()" class="btn-success">Exportar CSV</button>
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
                            <!-- Datos dinámicos -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="../../assets/js/modules/reportes.js"></script>
<?php 
require_once '../../includes/footer.php';
?>