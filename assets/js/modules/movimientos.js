document.addEventListener('DOMContentLoaded', function() {
    cargarProductos();
    inicializarFechas();
    cargarMovimientos();
    
    const movimientoForm = document.getElementById('movimientoForm');
    if (movimientoForm) {
        movimientoForm.addEventListener('submit', registrarMovimiento);
    }

    const selectProducto = document.getElementById('producto');
    if (selectProducto) {
        selectProducto.addEventListener('change', actualizarInfoStock);
    }
});

// Funciones de inicialización
function inicializarFechas() {
    const hoy = new Date().toISOString().split('T')[0];
    const inicioMes = new Date(new Date().getFullYear(), new Date().getMonth(), 1)
        .toISOString().split('T')[0];

    // Inicializar fechas para el historial
    document.getElementById('fechaInicio').value = inicioMes;
    document.getElementById('fechaFin').value = hoy;

    // Inicializar fechas para el resumen
    document.getElementById('fechaInicioResumen').value = inicioMes;
    document.getElementById('fechaFinResumen').value = hoy;
}

async function cargarProductos() {
    try {
        const response = await fetch('../../controllers/ProductoController.php?action=listar');
        const productos = await response.json();
        
        const selectProducto = document.getElementById('producto');
        selectProducto.innerHTML = '<option value="">Seleccione un producto</option>';
        
        productos.forEach(producto => {
            const option = new Option(
                `${producto.codigo} - ${producto.nombre} (Stock: ${producto.stock})`,
                producto.id
            );
            option.dataset.stock = producto.stock;
            option.dataset.stockMinimo = producto.stock_minimo;
            selectProducto.add(option);
        });
    } catch (error) {
        console.error('Error al cargar productos:', error);
    }
}

// Funciones de gestión de movimientos
async function registrarMovimiento(e) {
    e.preventDefault();

    const formData = new FormData();
    formData.append('action', 'registrar');
    formData.append('producto_id', document.getElementById('producto').value);
    formData.append('tipo', document.getElementById('tipo').value);
    formData.append('cantidad', document.getElementById('cantidad').value);
    formData.append('motivo', document.getElementById('motivo').value);

    try {
        const response = await fetch('../../controllers/MovimientoController.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            alert('Movimiento registrado con éxito');
            document.getElementById('movimientoForm').reset();
            cargarProductos();
            cargarMovimientos();
            actualizarInfoStock();
        } else {
            alert(result.message || 'Error al registrar el movimiento');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al procesar la solicitud');
    }
}

async function cargarMovimientos() {
    const fechaInicio = document.getElementById('fechaInicio').value;
    const fechaFin = document.getElementById('fechaFin').value;
    const tipo = document.getElementById('tipoFiltro').value;

    try {
        const url = new URL('../../controllers/MovimientoController.php', window.location.href);
        url.searchParams.append('action', 'listar');
        url.searchParams.append('fecha_inicio', fechaInicio);
        url.searchParams.append('fecha_fin', fechaFin);
        if (tipo) url.searchParams.append('tipo', tipo);

        const response = await fetch(url);
        const movimientos = await response.json();

        const tbody = document.querySelector('#tablaMovimientos tbody');
        tbody.innerHTML = '';

        movimientos.forEach(movimiento => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${formatearFecha(movimiento.fecha)}</td>
                <td>${movimiento.producto_nombre}</td>
                <td>${capitalize(movimiento.tipo)}</td>
                <td>${movimiento.cantidad}</td>
                <td>${movimiento.motivo}</td>
                <td>${movimiento.usuario_nombre}</td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error al cargar movimientos:', error);
    }
}

async function cargarResumen() {
    const fechaInicio = document.getElementById('fechaInicioResumen').value;
    const fechaFin = document.getElementById('fechaFinResumen').value;

    try {
        const url = new URL('../../controllers/MovimientoController.php', window.location.href);
        url.searchParams.append('action', 'resumen');
        url.searchParams.append('fecha_inicio', fechaInicio);
        url.searchParams.append('fecha_fin', fechaFin);

        const response = await fetch(url);
        const resumen = await response.json();

        const tbody = document.querySelector('#tablaResumen tbody');
        tbody.innerHTML = '';

        resumen.forEach(item => {
            const movimientoNeto = parseInt(item.total_entradas) - parseInt(item.total_salidas);
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${item.codigo}</td>
                <td>${item.producto}</td>
                <td>${item.stock_actual}</td>
                <td>${item.total_entradas}</td>
                <td>${item.total_salidas}</td>
                <td class="${movimientoNeto >= 0 ? 'positivo' : 'negativo'}">${movimientoNeto}</td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error al cargar resumen:', error);
    }
}

// Funciones auxiliares
function actualizarInfoStock() {
    const selectProducto = document.getElementById('producto');
    const infoDiv = document.getElementById('stockInfo');
    const selectedOption = selectProducto.selectedOptions[0];

    if (selectedOption && selectedOption.value) {
        const stock = selectedOption.dataset.stock;
        const stockMinimo = selectedOption.dataset.stockMinimo;
        const estado = stock <= stockMinimo ? 'bajo' : 'normal';

        infoDiv.innerHTML = `
            <p>Stock actual: <span class="stock-${estado}">${stock}</span></p>
            <p>Stock mínimo: ${stockMinimo}</p>
        `;
    } else {
        infoDiv.innerHTML = '';
    }
}

function cambiarTab(tab) {
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

    document.querySelector(`[onclick="cambiarTab('${tab}')"]`).classList.add('active');
    document.getElementById(`tab${capitalize(tab)}`).classList.add('active');

    if (tab === 'historial') {
        cargarMovimientos();
    } else if (tab === 'resumen') {
        cargarResumen();
    }
}

function aplicarFiltros() {
    cargarMovimientos();
}

function exportarMovimientos() {
    const fechaInicio = document.getElementById('fechaInicio').value;
    const fechaFin = document.getElementById('fechaFin').value;
    const tipo = document.getElementById('tipoFiltro').value;

    const url = new URL('../../controllers/MovimientoController.php', window.location.href);
    url.searchParams.append('action', 'exportar');
    url.searchParams.append('fecha_inicio', fechaInicio);
    url.searchParams.append('fecha_fin', fechaFin);
    if (tipo) url.searchParams.append('tipo', tipo);

    window.location.href = url.toString();
}

function formatearFecha(fecha) {
    return new Date(fecha).toLocaleString('es-ES');
}

function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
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