<?php 
require_once '../../includes/header.php';
?>
        <header class="main-header">
            <h1>Gestión de Productos</h1>
            <div class="user-info">
                Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?>
                <button onclick="logout()" class="btn-secondary">Cerrar Sesión</button>
            </div>
        </header>

        <div class="filters-section">
            <div class="filter-group">
                <label for="categoria">Categoría:</label>
                <select id="categoria">
                    <option value="">Todas</option>
                </select>

                <label for="estado">Estado:</label>
                <select id="estado">
                    <option value="">Todos</option>
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                    <option value="por_vencer">Por Vencer</option>
                </select>

                <label>
                    <input type="checkbox" id="stockBajo"> Solo Stock Bajo
                </label>

                <button onclick="aplicarFiltros()" class="btn-primary">Aplicar Filtros</button>
            </div>
            
            <button onclick="mostrarFormularioProducto()" class="btn-success">Nuevo Producto</button>
        </div>

        <div class="table-container">
            <table id="tablaProductos">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Stock</th>
                        <th>Stock Mínimo</th>
                        <th>Precio Venta</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Los datos se cargarán dinámicamente -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal para crear/editar producto -->
    <div id="productoModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Nuevo Producto</h2>
            <form id="productoForm">
                <input type="hidden" id="productoId">
                <div class="form-group">
                    <label for="codigo">Código:</label>
                    <input type="text" id="codigo" required>
                </div>
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea id="descripcion"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="categoriaId">Categoría:</label>
                        <select id="categoriaId" required></select>
                    </div>
                    <div class="form-group">
                        <label for="proveedorId">Proveedor:</label>
                        <select id="proveedorId" required></select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="stock">Stock Inicial:</label>
                        <input type="number" id="stock" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="stockMinimo">Stock Mínimo:</label>
                        <input type="number" id="stockMinimo" min="0" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="precioCompra">Precio Compra:</label>
                        <input type="number" id="precioCompra" step="0.01" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="precioVenta">Precio Venta:</label>
                        <input type="number" id="precioVenta" step="0.01" min="0" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="fechaVencimiento">Fecha Vencimiento:</label>
                    <input type="date" id="fechaVencimiento">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Guardar</button>
                    <button type="button" class="btn-secondary" onclick="cerrarModal()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../../assets/js/modules/productos.js"></script>
<?php 
require_once '../../includes/footer.php';
?>