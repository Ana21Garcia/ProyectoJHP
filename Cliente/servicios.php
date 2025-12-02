<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DINAMO - Servicios</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Flatpickr CSS para el calendario -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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
        
        .status-pendiente {
            color: #ffc107;
            font-weight: 500;
        }
        
        .status-completado {
            color: #28a745;
            font-weight: 500;
        }
        
        .status-proceso {
            color: #17a2b8;
            font-weight: 500;
        }

        .calendar-container {
            margin-bottom: 20px;
        }

        .time-slots {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .time-slot {
            padding: 10px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .time-slot:hover {
            background-color: #e9ecef;
        }

        .time-slot.selected {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }

        .time-slot.disabled {
            background-color: #f8f9fa;
            color: #6c757d;
            cursor: not-allowed;
        }

        .alert-container {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 1050;
            max-width: 400px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .form-actions button {
            flex: 1;
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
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
            <h2 class="page-title">Servicios</h2>
            <div style="width: 140px;"></div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-tools me-2"></i>Servicios Programados</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nombre del Cliente</th>
                                        <th>Motocicleta</th>
                                        <th>Servicio</th>
                                        <th>Fecha Programada</th>
                                        <th>Técnico Asignado</th>
                                        <th>Costo</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="servicios-body">
                                    <!-- Los servicios se cargarán dinámicamente con JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-plus-circle me-2"></i>Agendar Nueva Cita</h5>
                    </div>
                    <div class="card-body">
                        <form id="form-cita">
                            <div class="mb-3">
                                <label for="datos-tecnicos" class="form-label required-field">Datos Técnicos de la Motocicleta</label>
                                <textarea class="form-control" id="datos-tecnicos" name="datos-tecnicos" rows="3" required placeholder="Ingrese marca, modelo, año, placa y problemas específicos..."></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="nombre-cliente" class="form-label required-field">Nombre del Cliente</label>
                                <input type="text" class="form-control" id="nombre-cliente" name="nombre-cliente" required>
                            </div>
                            <div class="mb-3">
                                <label for="tipo-servicio" class="form-label required-field">Tipo de Servicio/Mantenimiento</label>
                                <select class="form-control" id="tipo-servicio" name="tipo-servicio" required>
                                    <option value="">Seleccione un servicio...</option>
                                    <option value="mantenimiento_preventivo">Mantenimiento Preventivo</option>
                                    <option value="cambio_aceite">Cambio de Aceite y Filtro</option>
                                    <option value="revision_frenos">Revisión y Reparación de Frenos</option>
                                    <option value="ajuste_cadena">Ajuste y Lubricación de Cadena</option>
                                    <option value="sincronizacion_carburador">Sincronización de Carburador</option>
                                    <option value="revision_electrico">Revisión del Sistema Eléctrico</option>
                                    <option value="reparacion_motor">Reparación de Motor</option>
                                    <option value="lavado_detailing">Lavado y Detailing</option>
                                    <option value="pintura_personalizacion">Pintura y Personalización</option>
                                    <option value="diagnostico_general">Diagnóstico General</option>
                                </select>
                            </div>
                            
                            <!-- Sección de calendario -->
                            <div class="mb-3">
                                <label for="fecha-cita" class="form-label required-field">Fecha de la Cita</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="fecha-cita" name="fecha-cita" required readonly>
                                    <button class="btn btn-outline-secondary" type="button" id="btn-calendario">
                                        <i class="fas fa-calendar-alt"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Sección de horarios -->
                            <div class="mb-3" id="horarios-container" style="display: none;">
                                <label class="form-label required-field">Horario Disponible</label>
                                <div class="time-slots" id="time-slots">
                                    <!-- Los horarios se cargarán dinámicamente con JavaScript -->
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="empleado-asignado" class="form-label required-field">Empleado Asignado</label>
                                <select class="form-control" id="empleado-asignado" name="empleado-asignado" required>
                                    <option value="">Seleccione un empleado...</option>
                                    <!-- Los empleados se cargarán dinámicamente con JavaScript -->
                                </select>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-calendar-plus me-1"></i> Agendar Cita
                                </button>
                                <button type="button" class="btn btn-secondary" id="btn-cancelar">
                                    <i class="fas fa-times me-1"></i> Cancelar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
    <script>
        // Datos de ejemplo para servicios
        let servicios = [
            { 
                id: "SERV-001", 
                cliente: "Juan Pérez", 
                motocicleta: "Yamaha R15 - 2020 - ABC123", 
                servicio: "Cambio de aceite y filtro", 
                fecha: "2024-01-15 09:00", 
                tecnico: "Carlos Rodríguez", 
                costo: 450.00, 
                estado: "Completado" 
            },
            { 
                id: "SERV-002", 
                cliente: "María García", 
                motocicleta: "Honda CBR 250 - 2019 - DEF456", 
                servicio: "Revisión general", 
                fecha: "2024-01-18 14:00", 
                tecnico: "Ana Martínez", 
                costo: 800.00, 
                estado: "En Proceso" 
            },
            { 
                id: "SERV-003", 
                cliente: "Roberto López", 
                motocicleta: "Suzuki GSX-R - 2021 - GHI789", 
                servicio: "Reparación de frenos", 
                fecha: "2024-01-20 11:00", 
                tecnico: "Carlos Rodríguez", 
                costo: 1200.00, 
                estado: "Pendiente" 
            }
        ];

        // Datos de ejemplo para empleados
        const empleados = [
            { id: "EMP-001", nombre: "Carlos Rodríguez", especialidad: "Mecánica General" },
            { id: "EMP-002", nombre: "Ana Martínez", especialidad: "Sistema Eléctrico" },
            { id: "EMP-003", nombre: "Pedro Sánchez", especialidad: "Pintura y Detailing" },
            { id: "EMP-004", nombre: "Laura González", especialidad: "Diagnóstico" }
        ];

        // Horarios disponibles
        const horariosDisponibles = [
            "08:00", "09:00", "10:00", "11:00", 
            "12:00", "14:00", "15:00", "16:00"
        ];

        // Variables para el estado actual
        let fechaSeleccionada = null;
        let horaSeleccionada = null;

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

        // Función para cargar servicios en la tabla
        function cargarServicios() {
            const tbody = document.getElementById('servicios-body');
            tbody.innerHTML = '';
            
            servicios.forEach(servicio => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${servicio.cliente}</td>
                    <td>${servicio.motocicleta}</td>
                    <td>${servicio.servicio}</td>
                    <td>${formatearFecha(servicio.fecha)}</td>
                    <td>${servicio.tecnico}</td>
                    <td>$${servicio.costo.toFixed(2)}</td>
                    <td>
                        ${servicio.estado === "Completado" ? 
                            '<span class="status-completado">Completado</span>' : 
                         servicio.estado === "En Proceso" ? 
                            '<span class="status-proceso">En Proceso</span>' : 
                            '<span class="status-pendiente">Pendiente</span>'}
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Función para formatear fecha
        function formatearFecha(fechaString) {
            const fecha = new Date(fechaString);
            return fecha.toLocaleDateString('es-ES', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // Función para cargar empleados en el select
        function cargarEmpleados() {
            const selectEmpleado = document.getElementById('empleado-asignado');
            selectEmpleado.innerHTML = '<option value="">Seleccione un empleado...</option>';
            
            empleados.forEach(empleado => {
                const option = document.createElement('option');
                option.value = empleado.id;
                option.textContent = `${empleado.nombre} - ${empleado.especialidad}`;
                selectEmpleado.appendChild(option);
            });
        }

        // Función para cargar horarios disponibles
        function cargarHorarios() {
            const timeSlotsContainer = document.getElementById('time-slots');
            timeSlotsContainer.innerHTML = '';
            
            horariosDisponibles.forEach(horario => {
                const timeSlot = document.createElement('div');
                timeSlot.className = 'time-slot';
                timeSlot.textContent = horario;
                timeSlot.setAttribute('data-hora', horario);
                
                // Verificar si el horario ya está ocupado
                const horarioOcupado = servicios.some(servicio => {
                    const servicioHora = servicio.fecha.split(' ')[1];
                    const servicioFecha = servicio.fecha.split(' ')[0];
                    return servicioFecha === fechaSeleccionada && servicioHora === horario;
                });
                
                if (horarioOcupado) {
                    timeSlot.classList.add('disabled');
                } else {
                    timeSlot.addEventListener('click', function() {
                        // Deseleccionar todos los horarios
                        document.querySelectorAll('.time-slot').forEach(slot => {
                            slot.classList.remove('selected');
                        });
                        
                        // Seleccionar el horario clickeado
                        this.classList.add('selected');
                        horaSeleccionada = this.getAttribute('data-hora');
                    });
                }
                
                timeSlotsContainer.appendChild(timeSlot);
            });
        }

        // Función para limpiar el formulario
        function limpiarFormulario() {
            document.getElementById('form-cita').reset();
            document.getElementById('horarios-container').style.display = 'none';
            fechaSeleccionada = null;
            horaSeleccionada = null;
            
            // Deseleccionar todos los horarios
            document.querySelectorAll('.time-slot').forEach(slot => {
                slot.classList.remove('selected');
            });
        }

        // Inicialización cuando el DOM está listo
        document.addEventListener('DOMContentLoaded', function() {
            // Cargar datos iniciales
            cargarServicios();
            cargarEmpleados();
            
            // Configurar calendario
            const calendario = flatpickr("#fecha-cita", {
                locale: "es",
                minDate: "today",
                dateFormat: "Y-m-d",
                disable: [
                    function(date) {
                        // Deshabilitar fines de semana
                        return (date.getDay() === 0 || date.getDay() === 6);
                    }
                ],
                onChange: function(selectedDates, dateStr, instance) {
                    fechaSeleccionada = dateStr;
                    
                    // Mostrar horarios si se seleccionó una fecha
                    if (fechaSeleccionada) {
                        document.getElementById('horarios-container').style.display = 'block';
                        cargarHorarios();
                    } else {
                        document.getElementById('horarios-container').style.display = 'none';
                    }
                }
            });
            
            // Botón para abrir calendario
            document.getElementById('btn-calendario').addEventListener('click', function() {
                calendario.open();
            });
            
            // Manejo del formulario
            document.getElementById('form-cita').addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Validar campos obligatorios
                const datosTecnicos = document.getElementById('datos-tecnicos').value;
                const nombreCliente = document.getElementById('nombre-cliente').value;
                const tipoServicio = document.getElementById('tipo-servicio').value;
                const empleadoAsignado = document.getElementById('empleado-asignado').value;
                
                if (!datosTecnicos || !nombreCliente || !tipoServicio || !fechaSeleccionada || !horaSeleccionada || !empleadoAsignado) {
                    mostrarAlerta('Por favor complete todos los campos obligatorios.', 'error');
                    return;
                }
                
                // Obtener nombre del empleado seleccionado
                const empleadoSeleccionado = empleados.find(emp => emp.id === empleadoAsignado);
                
                // Crear nuevo servicio
                const nuevoServicio = {
                    id: "SERV-" + (servicios.length + 1).toString().padStart(3, '0'),
                    cliente: nombreCliente,
                    motocicleta: datosTecnicos.split('\n')[0], // Tomar primera línea como descripción breve
                    servicio: document.getElementById('tipo-servicio').options[document.getElementById('tipo-servicio').selectedIndex].text,
                    fecha: `${fechaSeleccionada} ${horaSeleccionada}`,
                    tecnico: empleadoSeleccionado.nombre,
                    costo: 0, // Se calcularía según el servicio
                    estado: "Pendiente"
                };
                
                // Agregar servicio
                servicios.push(nuevoServicio);
                
                // Actualizar tabla
                cargarServicios();
                
                // Mostrar mensaje de éxito
                mostrarAlerta('Cita agendada exitosamente.', 'success');
                
                // Limpiar formulario
                limpiarFormulario();
            });
            
            // Botón cancelar
            document.getElementById('btn-cancelar').addEventListener('click', limpiarFormulario);
        });
    </script>
</body>
</html>