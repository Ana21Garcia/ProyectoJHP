<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DINAMO - Proveedores</title>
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
        
        .table th {
            background-color: #f1f1f1;
        }
        
        .btn-action {
            padding: 5px 8px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-edit {
            background-color: #ffc107;
            color: #000;
        }
        
        .btn-edit:hover {
            background-color: #e0a800;
        }
        
        .btn-delete {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-delete:hover {
            background-color: #c82333;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .alert-container {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 1050;
            max-width: 400px;
        }
        
        .update-section {
            margin-top: 20px;
            text-align: right;
        }
        
        .editing-row {
            background-color: #fff3cd !important;
        }
        
        .form-control-sm {
            height: calc(1.5em + 0.5rem + 2px);
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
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
            <h2 class="page-title">Proveedores</h2>
            <div style="width: 140px;"></div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-plus-circle me-2"></i>Agregar Nuevo Proveedor</h5>
                    </div>
                    <div class="card-body">
                        <form id="form-proveedor">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre del Proveedor</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" required>
                            </div>
                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="correo" name="correo" required>
                            </div>
                            <div class="mb-3">
                                <label for="empresa" class="form-label">Empresa</label>
                                <input type="text" class="form-control" id="empresa" name="empresa" required>
                            </div>
                            <div class="mb-3">
                                <label for="dia_visita" class="form-label">Día de visita</label>
                                <select class="form-control" id="dia_visita" name="dia_visita" required>
                                    <option value="">Seleccione un día</option>
                                    <option value="Lunes">Lunes</option>
                                    <option value="Martes">Martes</option>
                                    <option value="Miércoles">Miércoles</option>
                                    <option value="Jueves">Jueves</option>
                                    <option value="Viernes">Viernes</option>
                                    <option value="Sábado">Sábado</option>
                                </select>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Agregar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Lista de Proveedores</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="tabla-proveedores">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Teléfono</th>
                                        <th>Correo</th>
                                        <th>Empresa</th>
                                        <th>Día de Visita</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="proveedores-body">
                                    <!-- Los proveedores se cargarán dinámicamente con JavaScript -->
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Botón para actualizar información -->
                        <div class="update-section" id="updateSection" style="display: none;">
                            <button class="btn btn-primary" id="btn-actualizar">
                                <i class="fas fa-sync-alt me-1"></i> Actualizar Información
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Datos de ejemplo para proveedores
        let proveedores = [
            { id: "PROV-001", nombre: "Proveedor 1", telefono: "555-123-4567", correo: "proveedor1@example.com", empresa: "Marca A", dia_visita: "Lunes" },
            { id: "PROV-002", nombre: "Proveedor 2", telefono: "555-987-6543", correo: "proveedor2@example.com", empresa: "Marca B", dia_visita: "Miércoles" },
            { id: "PROV-003", nombre: "Proveedor 3", telefono: "555-456-7890", correo: "proveedor3@example.com", empresa: "Marca C", dia_visita: "Viernes" }
        ];

        // Variable para rastrear si hay cambios pendientes
        let cambiosPendientes = false;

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

        // Función para cargar proveedores en la tabla
        function cargarProveedores() {
            const tbody = document.getElementById('proveedores-body');
            tbody.innerHTML = '';
            
            proveedores.forEach(proveedor => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${proveedor.id}</td>
                    <td>${proveedor.nombre}</td>
                    <td>${proveedor.telefono}</td>
                    <td>${proveedor.correo}</td>
                    <td>${proveedor.empresa}</td>
                    <td>${proveedor.dia_visita}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-action btn-edit btn-editar" title="Editar proveedor" data-id="${proveedor.id}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-action btn-delete btn-eliminar" title="Eliminar proveedor" data-id="${proveedor.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });
            
            // Agregar event listeners a los botones
            agregarEventListeners();
        }

        // Función para agregar event listeners a los botones de la tabla
        function agregarEventListeners() {
            // Botones de editar
            document.querySelectorAll('.btn-editar').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    editarProveedor(id);
                });
            });
            
            // Botones de eliminar
            document.querySelectorAll('.btn-eliminar').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    eliminarProveedor(id);
                });
            });
        }

        // Función para editar proveedor
        function editarProveedor(id) {
            const proveedor = proveedores.find(p => p.id === id);
            if (!proveedor) return;
            
            const tr = document.querySelector(`[data-id="${id}"]`).closest('tr');
            tr.classList.add('editing-row');
            
            // Reemplazar celdas con inputs
            tr.cells[1].innerHTML = `<input type="text" class="form-control form-control-sm" value="${proveedor.nombre}">`;
            tr.cells[2].innerHTML = `<input type="text" class="form-control form-control-sm" value="${proveedor.telefono}">`;
            tr.cells[3].innerHTML = `<input type="email" class="form-control form-control-sm" value="${proveedor.correo}">`;
            tr.cells[4].innerHTML = `<input type="text" class="form-control form-control-sm" value="${proveedor.empresa}">`;
            tr.cells[5].innerHTML = `
                <select class="form-control form-control-sm">
                    <option value="Lunes" ${proveedor.dia_visita === 'Lunes' ? 'selected' : ''}>Lunes</option>
                    <option value="Martes" ${proveedor.dia_visita === 'Martes' ? 'selected' : ''}>Martes</option>
                    <option value="Miércoles" ${proveedor.dia_visita === 'Miércoles' ? 'selected' : ''}>Miércoles</option>
                    <option value="Jueves" ${proveedor.dia_visita === 'Jueves' ? 'selected' : ''}>Jueves</option>
                    <option value="Viernes" ${proveedor.dia_visita === 'Viernes' ? 'selected' : ''}>Viernes</option>
                    <option value="Sábado" ${proveedor.dia_visita === 'Sábado' ? 'selected' : ''}>Sábado</option>
                </select>
            `;
            
            // Cambiar botones
            tr.cells[6].innerHTML = `
                <div class="action-buttons">
                    <button class="btn-action btn-success btn-guardar" data-id="${id}">
                        <i class="fas fa-save"></i>
                    </button>
                    <button class="btn-action btn-secondary btn-cancelar" data-id="${id}">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            // Agregar event listeners a los nuevos botones
            tr.querySelector('.btn-guardar').addEventListener('click', function() {
                guardarCambiosProveedor(id);
            });
            
            tr.querySelector('.btn-cancelar').addEventListener('click', function() {
                cancelarEdicion(id);
            });
            
            cambiosPendientes = true;
            mostrarSeccionActualizar();
        }

        // Función para guardar cambios de proveedor
        function guardarCambiosProveedor(id) {
            const tr = document.querySelector(`[data-id="${id}"]`).closest('tr');
            const proveedor = proveedores.find(p => p.id === id);
            
            // Obtener nuevos valores
            const nuevoNombre = tr.cells[1].querySelector('input').value;
            const nuevoTelefono = tr.cells[2].querySelector('input').value;
            const nuevoCorreo = tr.cells[3].querySelector('input').value;
            const nuevaEmpresa = tr.cells[4].querySelector('input').value;
            const nuevoDiaVisita = tr.cells[5].querySelector('select').value;
            
            // Verificar si el correo ya existe (excepto para el mismo proveedor)
            const correoExistente = proveedores.find(p => p.correo === nuevoCorreo && p.id !== id);
            if (correoExistente) {
                mostrarAlerta('Error: El correo electrónico ya está registrado.', 'error');
                return;
            }
            
            // Actualizar datos
            proveedor.nombre = nuevoNombre;
            proveedor.telefono = nuevoTelefono;
            proveedor.correo = nuevoCorreo;
            proveedor.empresa = nuevaEmpresa;
            proveedor.dia_visita = nuevoDiaVisita;
            
            // Recargar tabla
            cargarProveedores();
            mostrarAlerta('Proveedor actualizado correctamente.', 'success');
            
            cambiosPendientes = false;
            ocultarSeccionActualizar();
        }

        // Función para cancelar edición
        function cancelarEdicion(id) {
            cargarProveedores();
            cambiosPendientes = false;
            ocultarSeccionActualizar();
        }

        // Función para eliminar proveedor
        function eliminarProveedor(id) {
            const proveedor = proveedores.find(p => p.id === id);
            if (!proveedor) return;
            
            if (confirm(`¿Está seguro de eliminar a ${proveedor.nombre}?`)) {
                proveedores = proveedores.filter(p => p.id !== id);
                cargarProveedores();
                mostrarAlerta('Proveedor eliminado correctamente.', 'success');
                
                cambiosPendientes = true;
                mostrarSeccionActualizar();
            }
        }

        // Función para mostrar sección de actualizar
        function mostrarSeccionActualizar() {
            document.getElementById('updateSection').style.display = 'block';
        }

        // Función para ocultar sección de actualizar
        function ocultarSeccionActualizar() {
            document.getElementById('updateSection').style.display = 'none';
        }

        // Inicialización cuando el DOM está listo
        document.addEventListener('DOMContentLoaded', function() {
            // Cargar proveedores en la tabla
            cargarProveedores();
            
            // Manejo del formulario de proveedor
            document.getElementById('form-proveedor').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Obtener datos del formulario
                const nombre = document.getElementById('nombre').value;
                const telefono = document.getElementById('telefono').value;
                const correo = document.getElementById('correo').value;
                const empresa = document.getElementById('empresa').value;
                const dia_visita = document.getElementById('dia_visita').value;
                
                // Verificar si el correo ya existe
                const correoExistente = proveedores.find(p => p.correo === correo);
                if (correoExistente) {
                    mostrarAlerta('Error: El correo electrónico ya está registrado.', 'error');
                    return;
                }
                
                // Generar ID único
                const nuevoId = 'PROV-' + String(proveedores.length + 1).padStart(3, '0');
                
                // Agregar nuevo proveedor
                proveedores.push({
                    id: nuevoId,
                    nombre: nombre,
                    telefono: telefono,
                    correo: correo,
                    empresa: empresa,
                    dia_visita: dia_visita
                });
                
                // Recargar tabla
                cargarProveedores();
                
                // Mostrar mensaje de éxito
                mostrarAlerta('Proveedor registrado exitosamente.', 'success');
                
                // Limpiar formulario
                this.reset();
                
                cambiosPendientes = true;
                mostrarSeccionActualizar();
            });
            
            // Manejo del botón de actualizar información
            document.getElementById('btn-actualizar').addEventListener('click', function() {
                // En un sistema real, aquí se enviarían los cambios al servidor
                mostrarAlerta('Información actualizada correctamente en el sistema.', 'success');
                cambiosPendientes = false;
                ocultarSeccionActualizar();
            });
        });
    </script>
</body>
</html>