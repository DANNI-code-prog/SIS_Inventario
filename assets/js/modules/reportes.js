let chartMovimientos = null;
let chartTopProductos = null;

document.addEventListener('DOMContentLoaded', function() {
    inicializarFechas();
    cargarResumenGeneral();
    cargarReporteCategoria();
    cargarReporteMovimientos();
    cargarValoracionInventario();
    cargarProductosCriticos();
});

// Funciones de inicialización
function inicializarFechas() {
    const hoy = new Date().toISOString().split('T')[0];
    const inicioMes = new Date(new Date().getFullYear(), new Date().getMonth(), 1)
        .toISOString().split('T')[0];

    document.getElementById('fechaInicio').value = inicioMes;
    document.getElementById('fechaFin').value = hoy;
}

// Funciones de carga de datos
async function cargarResumenGeneral() {
    try {
        const response = await fetch('../../controllers/ReporteController.php?action=resumen_general');
        const data = await response.json();

        document.getElementById('totalProductos').textContent = data.total_productos;
        document.getElementById('productosBajos').textContent = data.productos_bajos;
        document.getElementById('productosPorVencer').textContent = data.productos_por_vencer;
    } catch (error) {
        console.error('Error al cargar resumen general:', error);
    }
}

async function cargarReporteCategoria() {
    try {
        const response = await fetch('../../controllers/ReporteController.php?action=reporte_categoria');
        const categorias = await response.json();

        const tbody = document.querySelector('#tablaCategoria tbody');
        tbody.innerHTML = '';

        categorias.forEach(categoria => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${categoria.nombre}</td>
                <td>${categoria.total_productos}</td>
                <td>$${parseFloat(categoria.valor_total).toFixed(2)}</td>
                <td>${categoria.stock_bajo}</td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error al cargar reporte por categoría:', error);
    }
}

async function cargarReporteMovimientos() {
    const fechaInicio = document.getElementById('fechaInicio').value;
    const fechaFin = document.getElementById('fechaFin').value;

    try {
        const url = new URL('../../controllers/ReporteController.php', window.location.href);
        url.searchParams.append('action', 'reporte_movimientos');
        url.searchParams.append('fecha_inicio', fechaInicio);
        url.searchParams.append('fecha_fin', fechaFin);

        const response = await fetch(url);
        const data = await response.json();

        actualizarGraficoMovimientos(data.movimientos_diarios);
        actualizarGraficoTopProductos(data.top_productos);
    } catch (error) {
        console.error('Error al cargar reporte de movimientos:', error);
    }
}

async function cargarValoracionInventario() {
    try {
        const response = await fetch('../../controllers/ReporteController.php?action=valoracion_inventario');
        const data = await response.json();

        const tbody = document.querySelector('#tablaValoracion tbody');
        tbody.innerHTML = '';

        let valorTotal = 0;
        data.forEach(item => {
            valorTotal += parseFloat(item.valor_total);
        });

        data.forEach(item => {
            const porcentaje = ((item.valor_total / valorTotal) * 100).toFixed(2);
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${item.categoria}</td>
                <td>$${parseFloat(item.valor_total).toFixed(2)}</td>
                <td>${porcentaje}%</td>
            `;
            tbody.appendChild(tr);
        });

        document.getElementById('valorTotal').textContent = `$${valorTotal.toFixed(2)}`;
    } catch (error) {
        console.error('Error al cargar valoración de inventario:', error);
    }
}

async function cargarProductosCriticos() {
    try {
        const response = await fetch('../../controllers/ReporteController.php?action=productos_criticos');
        const productos = await response.json();

        const tbody = document.querySelector('#tablaCriticos tbody');
        tbody.innerHTML = '';

        productos.forEach(producto => {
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

// Funciones de gráficos
function actualizarGraficoMovimientos(datos) {
    const ctx = document.getElementById('graficoMovimientos').getContext('2d');
    
    if (chartMovimientos) {
        chartMovimientos.destroy();
    }

    chartMovimientos = new Chart(ctx, {
        type: 'line',
        data: {
            labels: datos.map(d => d.fecha),
            datasets: [
                {
                    label: 'Entradas',
                    data: datos.map(d => d.entradas),
                    borderColor: '#4CAF50',
                    fill: false
                },
                {
                    label: 'Salidas',
                    data: datos.map(d => d.salidas),
                    borderColor: '#f44336',
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

function actualizarGraficoTopProductos(datos) {
    const ctx = document.getElementById('graficoTopProductos').getContext('2d');
    
    if (chartTopProductos) {
        chartTopProductos.destroy();
    }

    chartTopProductos = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: datos.map(d => d.producto),
            datasets: [{
                label: 'Total Movimientos',
                data: datos.map(d => d.total_movimientos),
                backgroundColor: '#2196F3'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// Funciones de exportación
function exportarReporteCategoria() {
    window.location.href = '../../controllers/ReporteController.php?action=exportar_categoria';
}

function exportarReporteMovimientos() {
    const fechaInicio = document.getElementById('fechaInicio').value;
    const fechaFin = document.getElementById('fechaFin').value;
    
    window.location.href = `../../controllers/ReporteController.php?action=exportar_movimientos&fecha_inicio=${fechaInicio}&fecha_fin=${fechaFin}`;
}

function exportarValoracion() {
    window.location.href = '../../controllers/ReporteController.php?action=exportar_valoracion';
}

function exportarCriticos() {
    window.location.href = '../../controllers/ReporteController.php?action=exportar_criticos';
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

function logout() {
    fetch('../../controllers/UsuarioController.php', {
        method: 'POST',
        body: new URLSearchParams({
            'action': 'logout'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '../../index.php';
        }
    })
    .catch(error => console.error('Error:', error));
}