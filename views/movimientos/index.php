<?php 
require_once '../../includes/header.php';
?>
        <header class="main-header">
            <h1>Control de Stock</h1>
            <div class="user-info">
                Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?>
                <button onclick="logout()" class="btn-secondary">Cerrar Sesión</button>
            </div>
        </header>

        <div class="tabs">
            <button class="tab-btn active" onclick="cambiarTab('movimientos')">Registrar Movimiento</button>
            <button class="tab-btn" onclick="cambiarTab('historial')">Historial</button>
            <button class="tab-btn" onclick="cambiarTab('resumen')">Resumen</button>
        </div>

        <!-- Pestaña de Registro de Movimientos -->
        <div id="tabMovimientos" class="tab-content active">
            <div class="form-container">
                <h2>Registrar Movimiento</h2>
                <form id="movimientoForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="producto">Producto:</label>
                            <select id="producto" name="producto_id" required></select>
                        </div>
                        <div class="form-group">
                            <label for="tipo">Tipo de Movimiento:</label>
                            <select id="tipo" name="tipo" required>
                                <option value="entrada">Entrada</option>
                                <option value="salida">Salida</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cantidad">Cantidad:</label>
                            <input type="number" id="cantidad" name="cantidad" min="1" required>
                        </div>
                        <div class="form-group">
                            <label for="motivo">Motivo:</label>
                            <input type="text" id="motivo" name="motivo" required>
                        </div>
                    </div>
                    <div class="stock-info" id="stockInfo">
                        <!-- La información del stock se mostrará aquí -->
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Registrar Movimiento</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Pestaña de Historial -->
        <div id="tabHistorial" class="tab-content">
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
                    <div class="form-group">
                        <label for="tipoFiltro">Tipo:</label>
                        <select id="tipoFiltro">
                            <option value="">Todos</option>
                            <option value="entrada">Entradas</option>
                            <option value="salida">Salidas</option>
                        </select>
                    </div>
                    <button onclick="aplicarFiltros()" class="btn-primary">Filtrar</button>
                </div>
                <button onclick="exportarMovimientos()" class="btn-success">Exportar CSV</button>
            </div>
            <div class="table-container">
                <table id="tablaMovimientos">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Producto</th>
                            <th>Tipo</th>
                            <th>Cantidad</th>
                            <th>Motivo</th>
                            <th>Usuario</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Los datos se cargarán dinámicamente -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pestaña de Resumen -->
        <div id="tabResumen" class="tab-content">
            <div class="filters-section">
                <div class="filter-group">
                    <div class="form-group">
                        <label for="fechaInicioResumen">Desde:</label>
                        <input type="date" id="fechaInicioResumen">
                    </div>
                    <div class="form-group">
                        <label for="fechaFinResumen">Hasta:</label>
                        <input type="date" id="fechaFinResumen">
                    </div>
                    <button onclick="cargarResumen()" class="btn-primary">Generar Resumen</button>
                </div>
            </div>
            <div class="table-container">
                <table id="tablaResumen">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Stock Actual</th>
                            <th>Total Entradas</th>
                            <th>Total Salidas</th>
                            <th>Movimiento Neto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Los datos se cargarán dinámicamente -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="../../assets/js/modules/movimientos.js"></script>
<?php 
require_once '../../includes/footer.php';
?>