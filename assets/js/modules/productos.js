document.addEventListener('DOMContentLoaded', function() {
    cargarCategorias();
    cargarProveedores();
    cargarProductos();

    // Configurar el formulario
    const productoForm = document.getElementById('productoForm');
    if (productoForm) {
        productoForm.addEventListener('submit', guardarProducto);
    }

    // Configurar el cierre del modal
    const closeBtn = document.querySelector('.close');
    if (closeBtn) {
        closeBtn.addEventListener('click', cerrarModal);
    }
});

// Funciones de carga de datos
async function cargarCategorias() {
    try {
        const response = await fetch('../../controllers/CategoriaController.php?action=listar');
        const categorias = await response.json();
        
        const selectCategorias = document.getElementById('categoria');
        const selectCategoriasModal = document.getElementById('categoriaId');
        
        categorias.forEach(categoria => {
            const option = new Option(categoria.nombre, categoria.id);
            selectCategorias.add(option.cloneNode(true));
            selectCategoriasModal.add(option);
        });
    } catch (error) {
        console.error('Error al cargar categorías:', error);
    }
}

async function cargarProveedores() {
    try {
        const response = await fetch('../../controllers/ProveedorController.php?action=listar');
        const proveedores = await response.json();
        
        const selectProveedores = document.getElementById('proveedorId');
        proveedores.forEach(proveedor => {
            selectProveedores.add(new Option(proveedor.nombre, proveedor.id));
        });
    } catch (error) {
        console.error('Error al cargar proveedores:', error);
    }
}

async function cargarProductos() {
    try {
        const categoria = document.getElementById('categoria').value;
        const estado = document.getElementById('estado').value;
        const stockBajo = document.getElementById('stockBajo').checked;

        const url = new URL('../../controllers/ProductoController.php', window.location.href);
        url.searchParams.append('action', 'listar');
        if (categoria) url.searchParams.append('categoria', categoria);
        if (estado) url.searchParams.append('estado', estado);
        if (stockBajo) url.searchParams.append('stock_bajo', '1');

        const response = await fetch(url);
        const productos = await response.json();
        
        const tbody = document.querySelector('#tablaProductos tbody');
        tbody.innerHTML = '';

        productos.forEach(producto => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${producto.codigo}</td>
                <td>${producto.nombre}</td>
                <td>${producto.categoria_nombre || 'Sin categoría'}</td>
                <td>${producto.stock}</td>
                <td>${producto.stock_minimo}</td>
                <td>$${parseFloat(producto.precio_venta).toFixed(2)}</td>
                <td>
                    <span class="estado-${producto.estado}">
                        ${producto.estado.charAt(0).toUpperCase() + producto.estado.slice(1)}
                    </span>
                </td>
                <td>
                    <button onclick="editarProducto(${producto.id})" class="btn-edit">Editar</button>
                    <button onclick="eliminarProducto(${producto.id})" class="btn-delete">Eliminar</button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    } catch (error) {
        console.error('Error al cargar productos:', error);
    }
}

// Funciones de gestión de productos
async function guardarProducto(e) {
    e.preventDefault();

    const productoId = document.getElementById('productoId').value;
    const data = {
        codigo: document.getElementById('codigo').value,
        nombre: document.getElementById('nombre').value,
        descripcion: document.getElementById('descripcion').value,
        categoria_id: document.getElementById('categoriaId').value,
        proveedor_id: document.getElementById('proveedorId').value,
        stock: document.getElementById('stock').value,
        stock_minimo: document.getElementById('stockMinimo').value,
        precio_compra: document.getElementById('precioCompra').value,
        precio_venta: document.getElementById('precioVenta').value,
        fecha_vencimiento: document.getElementById('fechaVencimiento').value,
        estado: 'activo'
    };

    try {
        const url = '../../controllers/ProductoController.php';
        const action = productoId ? 'actualizar' : 'crear';
        
        if (productoId) {
            data.id = productoId;
        }

        const formData = new FormData();
        formData.append('action', action);
        Object.keys(data).forEach(key => formData.append(key, data[key]));

        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            alert(productoId ? 'Producto actualizado con éxito' : 'Producto creado con éxito');
            cerrarModal();
            cargarProductos();
        } else {
            alert(result.message || 'Error al procesar la solicitud');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al procesar la solicitud');
    }
}

async function editarProducto(id) {
    try {
        const response = await fetch(`../../controllers/ProductoController.php?action=obtener&id=${id}`);
        const producto = await response.json();

        document.getElementById('productoId').value = producto.id;
        document.getElementById('codigo').value = producto.codigo;
        document.getElementById('nombre').value = producto.nombre;
        document.getElementById('descripcion').value = producto.descripcion;
        document.getElementById('categoriaId').value = producto.categoria_id;
        document.getElementById('proveedorId').value = producto.proveedor_id;
        document.getElementById('stock').value = producto.stock;
        document.getElementById('stockMinimo').value = producto.stock_minimo;
        document.getElementById('precioCompra').value = producto.precio_compra;
        document.getElementById('precioVenta').value = producto.precio_venta;
        document.getElementById('fechaVencimiento').value = producto.fecha_vencimiento;

        document.getElementById('modalTitle').textContent = 'Editar Producto';
        mostrarFormularioProducto();
    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar el producto');
    }
}

async function eliminarProducto(id) {
    if (!confirm('¿Está seguro de que desea eliminar este producto?')) {
        return;
    }

    try {
        const formData = new FormData();
        formData.append('action', 'eliminar');
        formData.append('id', id);

        const response = await fetch('../../controllers/ProductoController.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            alert('Producto eliminado con éxito');
            cargarProductos();
        } else {
            alert(result.message || 'Error al eliminar el producto');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al eliminar el producto');
    }
}

// Funciones auxiliares
function mostrarFormularioProducto() {
    document.getElementById('productoForm').reset();
    document.getElementById('productoId').value = '';
    document.getElementById('modalTitle').textContent = 'Nuevo Producto';
    document.getElementById('productoModal').style.display = 'block';
}

function cerrarModal() {
    document.getElementById('productoModal').style.display = 'none';
}

function aplicarFiltros() {
    cargarProductos();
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