<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DINAMO - Empleados</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Reset y estilos base */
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
        
        /* Header */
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
        
        .sale-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .sale-container h2 {
            margin-bottom: 20px;
            color: rgb(20, 3, 68);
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
        
        .empleado-activo {
            color: #28a745;
            font-weight: 500;
        }
        
        .empleado-inactivo {
            color: #dc3545;
            font-weight: 500;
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
            <h2 class="page-title">Empleados</h2>
            <div style="width: 140px;"></div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-users me-2"></i>Lista de Empleados</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="tabla-empleados">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Teléfono</th>
                                        <th>Email</th>
                                        <th>Rol/Permisos</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="empleados-body">
                                    <!-- Los empleados se cargarán dinámicamente con JavaScript -->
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

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-user-plus me-2"></i>Registrar Nuevo Empleado</h5>
                    </div>
                    <div class="card-body">
                        <form id="form-empleado">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="contrasena" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                            </div>
                            <div class="mb-3">
                                <label for="rol" class="form-label">Rol/Permisos</label>
                                <select class="form-control" id="rol" name="rol" required>
                                    <option value="">Seleccione un rol</option>
                                    <option value="Administrador">Administrador</option>
                                    <option value="Vendedor">Vendedor</option>
                                    <option value="Inventario">Inventario</option>
                                    <option value="Reportes">Reportes</option>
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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Datos de ejemplo para empleados
        let empleados = [
            { id: "EMP-001", nombre: "Juan Pérez", telefono: "555-123-4567", email: "juan@dinamo.com", rol: "Administrador", estado: "Activo" },
            { id: "EMP-002", nombre: "María García", telefono: "555-987-6543", email: "maria@dinamo.com", rol: "Vendedor", estado: "Activo" },
            { id: "EMP-003", nombre: "Roberto López", telefono: "555-456-7890", email: "roberto@dinamo.com", rol: "Inventario", estado: "Activo" },
            { id: "EMP-004", nombre: "Laura Hernández", telefono: "555-321-0987", email: "laura@dinamo.com", rol: "Reportes", estado: "Inactivo" },
            { id: "EMP-005", nombre: "Carlos Mendoza", telefono: "555-654-3210", email: "carlos@dinamo.com", rol: "Vendedor", estado: "Activo" }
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

        // Función para cargar empleados en la tabla
        function cargarEmpleados() {
            const tbody = document.getElementById('empleados-body');
            tbody.innerHTML = '';
            
            empleados.forEach(empleado => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${empleado.id}</td>
                    <td>${empleado.nombre}</td>
                    <td>${empleado.telefono}</td>
                    <td>${empleado.email}</td>
                    <td>${empleado.rol}</td>
                    <td>
                        <span class="${empleado.estado === 'Activo' ? 'empleado-activo' : 'empleado-inactivo'}">
                            ${empleado.estado}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-1 btn-editar" title="Editar" data-id="${empleado.id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger me-1 btn-eliminar" title="Eliminar" data-id="${empleado.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                        <button class="btn btn-sm btn-info btn-cambiar-rol" title="Cambiar Rol" data-id="${empleado.id}">
                            <i class="fas fa-user-cog"></i>
                        </button>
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
                    editarEmpleado(id);
                });
            });
            
            // Botones de eliminar
            document.querySelectorAll('.btn-eliminar').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    eliminarEmpleado(id);
                });
            });
            
            // Botones de cambiar rol
            document.querySelectorAll('.btn-cambiar-rol').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    cambiarRolEmpleado(id);
                });
            });
        }

        // Función para editar empleado
        function editarEmpleado(id) {
            const empleado = empleados.find(e => e.id === id);
            if (!empleado) return;
            
            const tr = document.querySelector(`[data-id="${id}"]`).closest('tr');
            tr.classList.add('editing-row');
            
            // Reemplazar celdas con inputs
            tr.cells[1].innerHTML = `<input type="text" class="form-control form-control-sm" value="${empleado.nombre}">`;
            tr.cells[2].innerHTML = `<input type="text" class="form-control form-control-sm" value="${empleado.telefono}">`;
            tr.cells[3].innerHTML = `<input type="email" class="form-control form-control-sm" value="${empleado.email}">`;
            
            // Cambiar botones
            tr.cells[6].innerHTML = `
                <button class="btn btn-sm btn-success me-1 btn-guardar" data-id="${id}">
                    <i class="fas fa-save"></i>
                </button>
                <button class="btn btn-sm btn-secondary btn-cancelar" data-id="${id}">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            // Agregar event listeners a los nuevos botones
            tr.querySelector('.btn-guardar').addEventListener('click', function() {
                guardarCambiosEmpleado(id);
            });
            
            tr.querySelector('.btn-cancelar').addEventListener('click', function() {
                cancelarEdicion(id);
            });
            
            cambiosPendientes = true;
            mostrarSeccionActualizar();
        }

        // Función para guardar cambios de empleado
        function guardarCambiosEmpleado(id) {
            const tr = document.querySelector(`[data-id="${id}"]`).closest('tr');
            const empleado = empleados.find(e => e.id === id);
            
            // Obtener nuevos valores
            const nuevoNombre = tr.cells[1].querySelector('input').value;
            const nuevoTelefono = tr.cells[2].querySelector('input').value;
            const nuevoEmail = tr.cells[3].querySelector('input').value;
            
            // Verificar si el email ya existe (excepto para el mismo empleado)
            const emailExistente = empleados.find(e => e.email === nuevoEmail && e.id !== id);
            if (emailExistente) {
                mostrarAlerta('Error: El correo electrónico ya está registrado.', 'error');
                return;
            }
            
            // Actualizar datos
            empleado.nombre = nuevoNombre;
            empleado.telefono = nuevoTelefono;
            empleado.email = nuevoEmail;
            
            // Recargar tabla
            cargarEmpleados();
            mostrarAlerta('Empleado actualizado correctamente.', 'success');
            
            cambiosPendientes = false;
            ocultarSeccionActualizar();
        }

        // Función para cancelar edición
        function cancelarEdicion(id) {
            cargarEmpleados();
            cambiosPendientes = false;
            ocultarSeccionActualizar();
        }

        // Función para eliminar empleado
        function eliminarEmpleado(id) {
            const empleado = empleados.find(e => e.id === id);
            if (!empleado) return;
            
            if (confirm(`¿Está seguro de eliminar a ${empleado.nombre}?`)) {
                empleados = empleados.filter(e => e.id !== id);
                cargarEmpleados();
                mostrarAlerta('Empleado eliminado correctamente.', 'success');
                
                cambiosPendientes = true;
                mostrarSeccionActualizar();
            }
        }

        // Función para cambiar rol de empleado
        function cambiarRolEmpleado(id) {
            const empleado = empleados.find(e => e.id === id);
            if (!empleado) return;
            
            const nuevoRol = prompt(`Cambiar rol de ${empleado.nombre} (actual: ${empleado.rol}):\n\nOpciones: Administrador, Vendedor, Inventario, Reportes`, empleado.rol);
            
            if (nuevoRol && nuevoRol !== empleado.rol) {
                empleado.rol = nuevoRol;
                cargarEmpleados();
                mostrarAlerta(`Rol de ${empleado.nombre} cambiado a ${nuevoRol}.`, 'success');
                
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
            // Cargar empleados en la tabla
            cargarEmpleados();
            
            // Manejo del formulario de empleado
            document.getElementById('form-empleado').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Obtener datos del formulario
                const nombre = document.getElementById('nombre').value;
                const telefono = document.getElementById('telefono').value;
                const email = document.getElementById('email').value;
                const contrasena = document.getElementById('contrasena').value;
                const rol = document.getElementById('rol').value;
                
                // Verificar si el email ya existe
                const emailExistente = empleados.find(e => e.email === email);
                if (emailExistente) {
                    mostrarAlerta('Error: El correo electrónico ya está registrado.', 'error');
                    return;
                }
                
                // Generar ID único
                const nuevoId = 'EMP-' + String(empleados.length + 1).padStart(3, '0');
                
                // Agregar nuevo empleado
                empleados.push({
                    id: nuevoId,
                    nombre: nombre,
                    telefono: telefono,
                    email: email,
                    rol: rol,
                    estado: 'Activo'
                });
                
                // Recargar tabla
                cargarEmpleados();
                
                // Mostrar mensaje de éxito
                mostrarAlerta('Empleado registrado exitosamente.', 'success');
                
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