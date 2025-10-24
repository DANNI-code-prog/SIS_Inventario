document.addEventListener('DOMContentLoaded', function() {
    cargarEstadisticas();
    cargarProductosCriticos();
    cargarUltimosMovimientos();
    cargarGraficos();
});

async function cargarEstadisticas() {
    try {
        const response = await fetch('../../controllers/ReporteController.php?action=resumen_general');
        const data = await response.json();

        document.querySelector('#totalProductos .stat-value').textContent = data.total_productos;
        document.querySelector('#stockBajo .stat-value').textContent = data.productos_bajos;
        document.querySelector('#porVencer .stat-value').textContent = data.productos_por_vencer;
        document.querySelector('#valorInventario .stat-value').textContent = 
            `$${parseFloat(data.valor_total || 0).toFixed(2)}`;
    } catch (error) {
        console.error('Error al cargar estadísticas:', error);
    }
}

async function cargarProductosCriticos() {
    try {
        const response = await fetch('../../controllers/ReporteController.php?action=productos_criticos');
        const productos = await response.json();

        const tbody = document.querySelector('#tablaCriticos tbody');
        tbody.innerHTML = '';

        productos.slice(0, 5).forEach(producto => {
            const tr = document.createElement('tr');
            const estado = determinarEstadoCritico(producto);
            tr.innerHTML = `
                <td>${producto.nombre}</td>
                <td>${producto.stock}</td>
                <td>${producto.stock_minimo}</td>
                <td><span class="estado-${estado.clase}">${estado.texto}</span></td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error al cargar productos críticos:', error);
    }
}

async function cargarUltimosMovimientos() {
    try {
        const response = await fetch('../../controllers/MovimientoController.php?action=listar&limit=5');
        const movimientos = await response.json();

        const tbody = document.querySelector('#tablaMovimientos tbody');
        tbody.innerHTML = '';

        movimientos.forEach(movimiento => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${formatearFecha(movimiento.fecha)}</td>
                <td><span class="tipo-${movimiento.tipo}">${capitalize(movimiento.tipo)}</span></td>
                <td>${movimiento.producto_nombre}</td>
                <td>${movimiento.cantidad}</td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error al cargar últimos movimientos:', error);
    }
}

async function cargarGraficos() {
    try {
        // Cargar datos para los gráficos
        const fechaInicio = new Date();
        fechaInicio.setMonth(fechaInicio.getMonth() - 1);
        
        const responseMovimientos = await fetch(`../../controllers/ReporteController.php?action=reporte_movimientos&fecha_inicio=${fechaInicio.toISOString().split('T')[0]}`);
        const dataMovimientos = await responseMovimientos.json();

        const responseCategorias = await fetch('../../controllers/ReporteController.php?action=reporte_categoria');
        const dataCategorias = await responseCategorias.json();

        // Gráfico de Movimientos
        const ctxMovimientos = document.getElementById('graficoMovimientos').getContext('2d');
        new Chart(ctxMovimientos, {
            type: 'line',
            data: {
                labels: dataMovimientos.movimientos_diarios.map(d => formatearFecha(d.fecha)),
                datasets: [
                    {
                        label: 'Entradas',
                        data: dataMovimientos.movimientos_diarios.map(d => d.entradas),
                        borderColor: '#4CAF50',
                        fill: false
                    },
                    {
                        label: 'Salidas',
                        data: dataMovimientos.movimientos_diarios.map(d => d.salidas),
                        borderColor: '#f44336',
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Gráfico de Top Productos
        const ctxTop = document.getElementById('graficoTopProductos').getContext('2d');
        new Chart(ctxTop, {
            type: 'bar',
            data: {
                labels: dataMovimientos.top_productos.map(d => d.producto),
                datasets: [{
                    label: 'Total Movimientos',
                    data: dataMovimientos.top_productos.map(d => d.total_movimientos),
                    backgroundColor: '#2196F3'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Gráfico de Categorías
        const ctxCategorias = document.getElementById('graficoCategorias').getContext('2d');
        new Chart(ctxCategorias, {
            type: 'pie',
            data: {
                labels: dataCategorias.map(c => c.nombre),
                datasets: [{
                    data: dataCategorias.map(c => c.total_productos),
                    backgroundColor: [
                        '#4CAF50',
                        '#2196F3',
                        '#f44336',
                        '#ff9800',
                        '#9c27b0'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    } catch (error) {
        console.error('Error al cargar gráficos:', error);
    }
}

// Funciones auxiliares
function determinarEstadoCritico(producto) {
    if (producto.stock === 0) {
        return { clase: 'agotado', texto: 'AGOTADO' };
    } else if (producto.stock <= producto.stock_minimo) {
        return { clase: 'critico', texto: 'STOCK CRÍTICO' };
    } else if (producto.por_vencer) {
        return { clase: 'por-vencer', texto: 'POR VENCER' };
    }
    return { clase: 'normal', texto: 'NORMAL' };
}

function formatearFecha(fecha) {
    return new Date(fecha).toLocaleDateString('es-ES', {
        day: '2-digit',
        month: '2-digit'
    });
}

function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}