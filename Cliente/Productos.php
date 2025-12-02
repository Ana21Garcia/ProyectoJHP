<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DINAMO - Productos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            color: #333;
            line-height: 1.6;
        }
        
        .header {
            background-color: rgb(20, 3, 68);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
        }
        
        .logo-img {
            height: 50px;
            margin-right: 15px;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
        }
        
        .nav-item {
            margin-left: 20px;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 4px;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            background-color: rgba(255,255,255,0.2);
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .btn-return {
            background-color: #34495e;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-return:hover {
            color: #495057;
            background-color: #f8f9fa;
            border-color: #adb5bd;
            text-decoration: none;
        }
        
        .btn-return i {
            margin-right: 8px;
            font-size: 14px;
        }
        
        .page-title {
            color: #1a237e;
            font-weight: 600;
            margin: 0;
        }
        
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .status-active {
            color: #28a745;
            font-weight: 500;
        }
        
        .status-inactive {
            color: #dc3545;
            font-weight: 500;
        }
        
        .search-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .modal-content {
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(0,0,0,0.075);
        }
        
        .alert-container {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 1050;
            max-width: 400px;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container header-container">
            <div class="logo-container">
                <img src="../img/Sinfondo.png" alt="DINAMO" class="logo-img">
                <h1>DINAMO</h1>
            </div>
            
            <!-- MENÚ CORREGIDO -->
            <ul class="nav-menu">
                <li class="nav-item">
                    <a class="nav-link" href="../menu_principal.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../Cliente/empleados.php">Empleados</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../Cliente/proveedores.php">Proveedores</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../Cliente/Productos.php">Productos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../Cliente/inventario.php">Inventario</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../Cliente/venta.php">Ventas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../Cliente/reporte.php">Reportes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../Cliente/perfiles.php">Perfiles</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../Cliente/ayuda.php">Ayuda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../Cliente/servicios.php">Servicios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../Servidor/salir.php">Salir</a>
                </li>
            </ul>
        </div>
    </header>

    <!-- Alertas de mensajes -->
    <div class="alert-container" id="alertContainer">
        <!-- Las alertas se generarán dinámicamente con JavaScript -->
    </div>

    <div class="container mt-4">
        <div class="header-actions">
            <a href="../menu_principal.php" class="btn-return">
                <i class="fas fa-arrow-left"></i>Regresar al Menú
            </a>
            <h2 class="page-title">Productos</h2>
            <div style="width: 140px;"></div>
        </div>

        <!-- Sección de búsqueda -->
        <div class="search-section">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-3"><i class="fas fa-search me-2"></i>Búsqueda de Productos por Código</h5>
                    <div class="input-group">
                        <input type="text" class="form-control" id="buscar-codigo" placeholder="Ingrese el código del producto">
                        <button class="btn btn-primary" type="button" id="btn-buscar">
                            <i class="fas fa-search me-1"></i> Buscar
                        </button>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-outline-secondary" id="btn-ver-todos">
                        <i class="fas fa-list me-1"></i> Ver Todos los Productos
                    </button>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <!-- Tabla de detalles de productos registrados -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-boxes me-2"></i>Detalles de Productos Registrados</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="tabla-detalles">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Nombre</th>
                                        <th>Categoría</th>
                                        <th>Proveedor</th>
                                        <th>Piezas Disponibles</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="detalles-body">
                                    <!-- Los detalles se cargarán dinámicamente con JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Tabla de inventario -->
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-clipboard-list me-2"></i>Inventario de Productos</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Precio</th>
                                        <th>Marca</th>
                                        <th>Fecha Ingreso</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $productos = array(
                                        array("Motocicleta hitlós", "Fajo con detalle pintadas", "27000.00", "hitlós", "2025-05-28 17:06:24", "Active"),
                                        array("Bicicleta Montaña", "Bicicleta profesional para montaña", "8500.50", "Trek", "2025-05-27 10:15:30", "Active"),
                                        array("Casco Deportivo", "Casco de seguridad deportivo", "1200.00", "Bell", "2025-05-26 14:20:45", "Inactive"),
                                        array("Guantes Motociclista", "Guantes de cuero para motociclista", "650.75", "Alpinestars", "2025-05-25 09:30:15", "Active")
                                    );

                                    foreach ($productos as $producto) {
                                        echo "<tr>";
                                        echo "<td>" . $producto[0] . "</td>";
                                        echo "<td>" . $producto[1] . "</td>";
                                        echo "<td>$" . number_format($producto[2], 2) . "</td>";
                                        echo "<td>" . $producto[3] . "</td>";
                                        echo "<td>" . $producto[4] . "</td>";
                                        echo "<td>";
                                        if ($producto[5] == "Active") {
                                            echo "<span class='status-active'>" . $producto[5] . "</span>";
                                        } else {
                                            echo "<span class='status-inactive'>" . $producto[5] . "</span>";
                                        }
                                        echo "</td>";
                                        echo "<td>
                                                <button class='btn btn-sm btn-warning me-1'><i class='fas fa-edit'></i></button>
                                                <button class='btn btn-sm btn-danger'><i class='fas fa-trash'></i></button>
                                              </td>";
                                        echo "</tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-plus-circle me-2"></i>Registro de Productos</h5>
                    </div>
                    <div class="card-body">
                        <form id="form-producto">
                            <div class="mb-3">
                                <label for="codigo" class="form-label">Código del producto</label>
                                <input type="text" class="form-control" id="codigo" name="codigo" required>
                            </div>
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre del producto</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="mb-3">
                                <label for="categoria" class="form-label">Categoría</label>
                                <select class="form-control" id="categoria" name="categoria" required>
                                    <option value="">Seleccione una categoría</option>
                                    <option value="motocicleta">Motocicleta</option>
                                    <option value="refaccion">Refacción</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="proveedor" class="form-label">Proveedor</label>
                                <select class="form-control" id="proveedor" name="proveedor" required>
                                    <option value="">Seleccione un proveedor</option>
                                    <!-- Los proveedores se cargarán dinámicamente con JavaScript -->
                                </select>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Agregar Producto
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para modificar producto -->
    <div class="modal fade" id="modalModificar" tabindex="-1" aria-labelledby="modalModificarLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="modalModificarLabel">
                        <i class="fas fa-edit me-2"></i>Modificar Producto
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="form-modificar">
                        <input type="hidden" id="modificar-id">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modificar-codigo" class="form-label">Código</label>
                                    <input type="text" class="form-control" id="modificar-codigo" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modificar-nombre" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="modificar-nombre" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modificar-categoria" class="form-label">Categoría</label>
                                    <input type="text" class="form-control" id="modificar-categoria" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modificar-proveedor" class="form-label">Proveedor</label>
                                    <select class="form-control" id="modificar-proveedor">
                                        <!-- Los proveedores se cargarán dinámicamente con JavaScript -->
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modificar-piezas" class="form-label">Piezas Adquiridas</label>
                                    <input type="number" class="form-control" id="modificar-piezas" min="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modificar-estado" class="form-label">Estado de Llegada</label>
                                    <select class="form-control" id="modificar-estado">
                                        <option value="pendiente">Pendiente</option>
                                        <option value="en_camino">En Camino</option>
                                        <option value="recibido">Recibido</option>
                                        <option value="cancelado">Cancelado</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cerrar
                    </button>
                    <button type="button" class="btn btn-primary" id="btn-actualizar-producto">
                        <i class="fas fa-sync-alt me-1"></i> Actualizar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Datos de ejemplo para productos
        let productos = [
            { id: "PROD-001", codigo: "MOTO-001", nombre: "Motocicleta hitlós", categoria: "motocicleta", proveedor: "PROV-001", piezas: 5, estado: "recibido" },
            { id: "PROD-002", codigo: "BICI-001", nombre: "Bicicleta Montaña", categoria: "motocicleta", proveedor: "PROV-002", piezas: 10, estado: "recibido" },
            { id: "PROD-003", codigo: "CASC-001", nombre: "Casco Deportivo", categoria: "refaccion", proveedor: "PROV-003", piezas: 25, estado: "en_camino" },
            { id: "PROD-004", codigo: "GUAN-001", nombre: "Guantes Motociclista", categoria: "refaccion", proveedor: "PROV-001", piezas: 15, estado: "pendiente" }
        ];

        // Datos de ejemplo para proveedores
        let proveedores = [
            { id: "PROV-001", nombre: "Proveedor 1" },
            { id: "PROV-002", nombre: "Proveedor 2" },
            { id: "PROV-003", nombre: "Proveedor 3" }
        ];

        // Función para mostrar alertas
        function mostrarAlerta(mensaje, tipo) {
            const alertContainer = document.getElementById('alertContainer');
            const alertClass = tipo === 'success' ? 'alert-success' : 'alert-danger';
            const icon = tipo === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert ${alertClass} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                <i class="fas ${icon} me-2"></i>${mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            alertContainer.appendChild(alertDiv);
            
            // Auto-ocultar después de 5 segundos
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 5000);
        }

        // Función para cargar productos en la tabla de detalles
        function cargarProductos() {
            const tbody = document.getElementById('detalles-body');
            tbody.innerHTML = '';
            
            productos.forEach(producto => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${producto.codigo}</td>
                    <td>${producto.nombre}</td>
                    <td>${producto.categoria === 'motocicleta' ? 'Motocicleta' : 'Refacción'}</td>
                    <td>${obtenerNombreProveedor(producto.proveedor)}</td>
                    <td>${producto.piezas}</td>
                    <td>
                        <span class="${producto.estado === 'recibido' ? 'status-active' : 'status-inactive'}">
                            ${obtenerEstadoTexto(producto.estado)}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning btn-modificar" data-id="${producto.id}">
                            <i class="fas fa-edit"></i> Modificar
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
            
            // Agregar event listeners a los botones de modificar
            document.querySelectorAll('.btn-modificar').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    abrirModalModificar(id);
                });
            });
        }

        // Función para obtener el nombre del proveedor
        function obtenerNombreProveedor(idProveedor) {
            const proveedor = proveedores.find(p => p.id === idProveedor);
            return proveedor ? proveedor.nombre : 'Desconocido';
        }

        // Función para obtener el texto del estado
        function obtenerEstadoTexto(estado) {
            const estados = {
                'pendiente': 'Pendiente',
                'en_camino': 'En Camino',
                'recibido': 'Recibido',
                'cancelado': 'Cancelado'
            };
            return estados[estado] || estado;
        }

        // Función para cargar proveedores en los select
        function cargarProveedores() {
            const selectProveedor = document.getElementById('proveedor');
            const selectModificarProveedor = document.getElementById('modificar-proveedor');
            
            selectProveedor.innerHTML = '<option value="">Seleccione un proveedor</option>';
            selectModificarProveedor.innerHTML = '<option value="">Seleccione un proveedor</option>';
            
            proveedores.forEach(proveedor => {
                const option = document.createElement('option');
                option.value = proveedor.id;
                option.textContent = proveedor.nombre;
                
                selectProveedor.appendChild(option.cloneNode(true));
                selectModificarProveedor.appendChild(option);
            });
        }

        // Función para abrir modal de modificación
        function abrirModalModificar(id) {
            const producto = productos.find(p => p.id === id);
            if (!producto) return;
            
            document.getElementById('modificar-id').value = producto.id;
            document.getElementById('modificar-codigo').value = producto.codigo;
            document.getElementById('modificar-nombre').value = producto.nombre;
            document.getElementById('modificar-categoria').value = producto.categoria === 'motocicleta' ? 'Motocicleta' : 'Refacción';
            document.getElementById('modificar-proveedor').value = producto.proveedor;
            document.getElementById('modificar-piezas').value = producto.piezas;
            document.getElementById('modificar-estado').value = producto.estado;
            
            const modal = new bootstrap.Modal(document.getElementById('modalModificar'));
            modal.show();
        }

        // Función para buscar producto por código
        function buscarProducto() {
            const codigo = document.getElementById('buscar-codigo').value.trim();
            if (!codigo) {
                mostrarAlerta('Por favor ingrese un código para buscar.', 'error');
                return;
            }
            
            const producto = productos.find(p => p.codigo === codigo);
            if (producto) {
                abrirModalModificar(producto.id);
            } else {
                mostrarAlerta('No se encontró ningún producto con el código especificado.', 'error');
            }
        }

        // Inicialización cuando el DOM está listo
        document.addEventListener('DOMContentLoaded', function() {
            // Cargar productos y proveedores
            cargarProductos();
            cargarProveedores();
            
            // Manejo del formulario de producto
            document.getElementById('form-producto').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Obtener datos del formulario
                const codigo = document.getElementById('codigo').value;
                const nombre = document.getElementById('nombre').value;
                const categoria = document.getElementById('categoria').value;
                const proveedor = document.getElementById('proveedor').value;
                
                // Verificar si el código ya existe
                const codigoExistente = productos.find(p => p.codigo === codigo);
                if (codigoExistente) {
                    mostrarAlerta('Error: El código del producto ya está registrado.', 'error');
                    return;
                }
                
                // Generar ID único
                const nuevoId = 'PROD-' + String(productos.length + 1).padStart(3, '0');
                
                // Agregar nuevo producto
                productos.push({
                    id: nuevoId,
                    codigo: codigo,
                    nombre: nombre,
                    categoria: categoria,
                    proveedor: proveedor,
                    piezas: 0,
                    estado: 'pendiente'
                });
                
                // Recargar tabla
                cargarProductos();
                
                // Mostrar mensaje de éxito
                mostrarAlerta('Producto registrado exitosamente.', 'success');
                
                // Limpiar formulario
                this.reset();
            });
            
            // Manejo del botón de búsqueda
            document.getElementById('btn-buscar').addEventListener('click', buscarProducto);
            
            // Manejo del botón "Ver Todos"
            document.getElementById('btn-ver-todos').addEventListener('click', function() {
                cargarProductos();
                document.getElementById('buscar-codigo').value = '';
            });
            
            // Manejo del botón de actualizar en el modal
            document.getElementById('btn-actualizar-producto').addEventListener('click', function() {
                const id = document.getElementById('modificar-id').value;
                const producto = productos.find(p => p.id === id);
                
                if (producto) {
                    // Actualizar datos
                    producto.proveedor = document.getElementById('modificar-proveedor').value;
                    producto.piezas = parseInt(document.getElementById('modificar-piezas').value);
                    producto.estado = document.getElementById('modificar-estado').value;
                    
                    // Recargar tabla
                    cargarProductos();
                    
                    // Cerrar modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('modalModificar'));
                    modal.hide();
                    
                    // Mostrar mensaje de éxito
                    mostrarAlerta('Producto actualizado correctamente.', 'success');
                }
            });
            
            // Permitir búsqueda con Enter
            document.getElementById('buscar-codigo').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    buscarProducto();
                }
            });
        });
    </script>
</body>
</html>
