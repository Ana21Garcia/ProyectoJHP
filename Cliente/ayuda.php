<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DINAMO - Ayuda</title>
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
        
        /* Contenido principal */
        .content {
            flex: 1;
            padding: 20px 0;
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
        
        /* Estilos específicos para la ayuda */
        .help-card {
            border-left: 4px solid;
            height: 100%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .help-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
        }
        
        .module-empleados {
            border-left-color: #3498db;
        }
        
        .module-proveedores {
            border-left-color: #2ecc71;
        }
        
        .module-productos {
            border-left-color: #e74c3c;
        }
        
        .module-ventas {
            border-left-color: #f39c12;
        }
        
        .module-servicios {
            border-left-color: #9b59b6;
        }
        
        .module-inventario {
            border-left-color: #1abc9c;
        }
        
        .module-reportes {
            border-left-color: #34495e;
        }
        
        .module-perfiles {
            border-left-color: #7f8c8d;
        }
        
        .btn-help {
            background-color: #17a2b8;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }
        
        .btn-help:hover {
            background-color: #138496;
            color: white;
            transform: translateY(-2px);
        }
        
        .btn-help i {
            margin-right: 8px;
        }
        
        .alert-container {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 1050;
            max-width: 400px;
        }
        
        .help-section {
            margin-bottom: 30px;
        }
        
        .help-icon {
            font-size: 2rem;
            margin-bottom: 15px;
            color: #1a237e;
        }
        
        .contact-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 25px;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .contact-item i {
            font-size: 1.5rem;
            margin-right: 15px;
            width: 30px;
            text-align: center;
        }
        
        /* Footer */
        .footer {
            background-color: rgb(20, 3, 68);
            color: white;
            text-align: center;
            padding: 15px 0;
            margin-top: auto;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .nav-menu {
                margin-top: 15px;
                flex-wrap: wrap;
            }
            
            .nav-item {
                margin: 5px;
            }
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
            
            <!-- MENÚ CORREGIDO - Mismo estilo que en la imagen -->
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
    
    <div class="content">
        <div class="container">
            <a href="../menu_principal.php" class="btn-return">
                <i class="fas fa-arrow-left"></i> Regresar al Menú
            </a>
            
            <div class="sale-container">
                <h2><i class="fas fa-life-ring me-2"></i>Centro de Ayuda</h2>
                
                <div class="help-section">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card mb-4">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-download me-2"></i>Manuales de Usuario por Módulo
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-4">Descarga los manuales específicos para cada módulo del sistema. Cada manual contiene guías rápidas, instrucciones paso a paso y soluciones a problemas comunes.</p>
                                    
                                    <div class="row">
                                        <!-- Módulo Empleados -->
                                        <div class="col-md-6 mb-4">
                                            <div class="card help-card module-empleados">
                                                <div class="card-body">
                                                    <div class="text-center">
                                                        <div class="help-icon">
                                                            <i class="fas fa-users"></i>
                                                        </div>
                                                        <h5>Módulo de Empleados</h5>
                                                        <p class="text-muted">Gestión de personal, roles y permisos</p>
                                                        <button class="btn btn-help download-manual" data-modulo="empleados">
                                                            <i class="fas fa-download"></i> Descargar Manual
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Módulo Proveedores -->
                                        <div class="col-md-6 mb-4">
                                            <div class="card help-card module-proveedores">
                                                <div class="card-body">
                                                    <div class="text-center">
                                                        <div class="help-icon">
                                                            <i class="fas fa-truck"></i>
                                                        </div>
                                                        <h5>Módulo de Proveedores</h5>
                                                        <p class="text-muted">Administración de proveedores y contactos</p>
                                                        <button class="btn btn-help download-manual" data-modulo="proveedores">
                                                            <i class="fas fa-download"></i> Descargar Manual
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Módulo Productos -->
                                        <div class="col-md-6 mb-4">
                                            <div class="card help-card module-productos">
                                                <div class="card-body">
                                                    <div class="text-center">
                                                        <div class="help-icon">
                                                            <i class="fas fa-box"></i>
                                                        </div>
                                                        <h5>Módulo de Productos</h5>
                                                        <p class="text-muted">Catálogo, categorías y gestión de productos</p>
                                                        <button class="btn btn-help download-manual" data-modulo="productos">
                                                            <i class="fas fa-download"></i> Descargar Manual
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Módulo Ventas -->
                                        <div class="col-md-6 mb-4">
                                            <div class="card help-card module-ventas">
                                                <div class="card-body">
                                                    <div class="text-center">
                                                        <div class="help-icon">
                                                            <i class="fas fa-shopping-cart"></i>
                                                        </div>
                                                        <h5>Módulo de Ventas</h5>
                                                        <p class="text-muted">Procesos de venta, tickets y caja</p>
                                                        <button class="btn btn-help download-manual" data-modulo="ventas">
                                                            <i class="fas fa-download"></i> Descargar Manual
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Módulo Servicios -->
                                        <div class="col-md-6 mb-4">
                                            <div class="card help-card module-servicios">
                                                <div class="card-body">
                                                    <div class="text-center">
                                                        <div class="help-icon">
                                                            <i class="fas fa-tools"></i>
                                                        </div>
                                                        <h5>Módulo de Servicios</h5>
                                                        <p class="text-muted">Agendamiento y gestión de servicios</p>
                                                        <button class="btn btn-help download-manual" data-modulo="servicios">
                                                            <i class="fas fa-download"></i> Descargar Manual
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Módulo Inventario -->
                                        <div class="col-md-6 mb-4">
                                            <div class="card help-card module-inventario">
                                                <div class="card-body">
                                                    <div class="text-center">
                                                        <div class="help-icon">
                                                            <i class="fas fa-clipboard-list"></i>
                                                        </div>
                                                        <h5>Módulo de Inventario</h5>
                                                        <p class="text-muted">Control de stock y existencias</p>
                                                        <button class="btn btn-help download-manual" data-modulo="inventario">
                                                            <i class="fas fa-download"></i> Descargar Manual
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <!-- Información de contacto -->
                            <div class="contact-info mb-4">
                                <h4><i class="fas fa-headset me-2"></i>Soporte Técnico</h4>
                                <div class="contact-item">
                                    <i class="fas fa-phone"></i>
                                    <div>
                                        <strong>Teléfono</strong><br>
                                        +52 248 123 4567
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <i class="fas fa-envelope"></i>
                                    <div>
                                        <strong>Email</strong><br>
                                        soporte@dinamo.com
                                    </div>
                                </div>
                                <div class="contact-item">
                                    <i class="fas fa-clock"></i>
                                    <div>
                                        <strong>Horario de atención</strong><br>
                                        Lunes a Viernes: 8:00 - 18:00
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Preguntas frecuentes -->
                            <div class="card">
                                <div class="card-header bg-info text-white">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-question-circle me-2"></i>Preguntas Frecuentes
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="accordion" id="faqAccordion">
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                                    ¿Cómo restablecer mi contraseña?
                                                </button>
                                            </h2>
                                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                                <div class="accordion-body">
                                                    Contacta al administrador del sistema para que pueda restablecer tu contraseña.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                                    ¿Cómo generar un reporte de ventas?
                                                </button>
                                            </h2>
                                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                                <div class="accordion-body">
                                                    Dirígete al módulo de Reportes, selecciona el tipo de reporte y el período deseado.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                                    ¿El sistema funciona sin conexión a internet?
                                                </button>
                                            </h2>
                                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                                <div class="accordion-body">
                                                    Sí, el sistema funciona de manera local. Solo necesitas conexión a internet para actualizaciones.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>Sistema DINAMO &copy; 2024 - Centro de Ayuda</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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

        // Función para simular la descarga de un PDF
        function descargarManual(modulo) {
            // En un sistema real, aquí se descargaría un archivo PDF real
            // Por ahora simulamos la descarga con un mensaje
            
            const nombresModulos = {
                'empleados': 'Manual de Empleados',
                'proveedores': 'Manual de Proveedores', 
                'productos': 'Manual de Productos',
                'ventas': 'Manual de Ventas',
                'servicios': 'Manual de Servicios',
                'inventario': 'Manual de Inventario'
            };
            
            const nombreManual = nombresModulos[modulo] || 'Manual del Sistema';
            
            // Simular tiempo de descarga
            mostrarAlerta(`Iniciando descarga: ${nombreManual}.pdf`, 'success');
            
            // Simular la descarga después de un breve retraso
            setTimeout(() => {
                // Crear un enlace de descarga simulado
                const enlace = document.createElement('a');
                enlace.href = '#'; // En un sistema real sería la URL del PDF
                enlace.download = `${nombreManual}.pdf`;
                enlace.style.display = 'none';
                document.body.appendChild(enlace);
                enlace.click();
                document.body.removeChild(enlace);
                
                mostrarAlerta(`¡Descarga completada! ${nombreManual}.pdf`, 'success');
            }, 1500);
        }

        // Inicialización cuando el DOM está listo
        document.addEventListener('DOMContentLoaded', function() {
            // Agregar event listeners a los botones de descarga
            document.querySelectorAll('.download-manual').forEach(boton => {
                boton.addEventListener('click', function() {
                    const modulo = this.getAttribute('data-modulo');
                    descargarManual(modulo);
                });
            });
            
            // Agregar botón de ayuda al header (simulación de botón en otros módulos)
            const headerActions = document.querySelector('.header-actions');
            if (headerActions) {
                const botonAyuda = document.createElement('button');
                botonAyuda.className = 'btn btn-help';
                botonAyuda.innerHTML = '<i class="fas fa-question-circle me-1"></i> Ayuda';
                botonAyuda.style.marginLeft = '10px';
                botonAyuda.addEventListener('click', function() {
                    window.location.href = 'ayuda.php';
                });
                headerActions.appendChild(botonAyuda);
            }
        });
    </script>
</body>
</html>