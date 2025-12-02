<?php
session_start();
if (empty($_SESSION['active'])) {
    header('location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu Principal</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        
        /* Header styles */
        .header {
            background-color: rgb(20, 3, 68);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
        }
        
        .align-items-center {
            align-items: center;
        }
        
        .col-md-3, .col-md-4, .col-md-6, .col-md-9 {
            padding: 0 15px;
        }
        
        .col-md-3 { width: 25%; }
        .col-md-4 { width: 33.333%; }
        .col-md-6 { width: 50%; }
        .col-md-9 { width: 75%; }
        
        .d-flex {
            display: flex;
        }
        
        .m-0 { margin: 0; }
        .mb-0 { margin-bottom: 0; }
        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .mt-3 { margin-top: 1rem; }
        .mt-5 { margin-top: 3rem; }
        
        /* Navigation */
        .nav {
            display: flex;
            list-style: none;
        }
        
        .justify-content-end {
            justify-content: flex-end;
        }
        
        .nav-item {
            margin-left: 15px;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            padding: 5px 0;
        }
        
        .nav-link:hover {
            color: #87CEEB;
            transform: translateY(-2px);
        }
        
        /* Main content */
        main {
            padding: 30px 0;
        }
        
        .my-5 {
            margin-top: 3rem;
            margin-bottom: 3rem;
        }
        
        /* Sidebar */
        .sidebar-menu {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .search-box {
            margin-bottom: 20px;
        }
        
        .input-group {
            display: flex;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px 0 0 5px;
            outline: none;
        }
        
        /* Buttons */
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-orange {
            background-color: #FF8C00;
            color: white;
        }
        
        .btn-orange:hover {
            background-color: #E67300;
        }
        
        .w-100 {
            width: 100%;
        }
        
        /* Menu items */
        .menu-item {
            padding: 10px 15px;
            margin-bottom: 5px;
            border-radius: 5px;
            transition: all 0.3s;
            cursor: pointer;
            font-weight: 500;
        }
        
        .menu-item:hover {
            background-color: #FFE4C4;
            transform: translateX(5px);
        }
        
        .menu-item.active {
            background-color: #FF8C00;
            color: white;
        }
        
        /* Info box */
        .info-box {
            background-color: #FFE4C4;
            border-left: 4px solid #FF8C00;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        /* Section title */
        .section-title {
            color: rgb(20, 3, 68);
            border-bottom: 2px solid #FF8C00;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        /* Cards */
        .card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .card-product {
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .card-product:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        
        .card-img-top {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        
        .card-body {
            padding: 15px;
        }
        
        .card-title {
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .card-text {
            margin-bottom: 15px;
            color: #666;
            font-size: 0.9rem;
        }
        
        .card-header {
            padding: 15px;
            background-color: #FF8C00;
            color: white;
        }
        
        /* Tables */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .table th, .table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .table th {
            font-weight: bold;
        }
        
        .text-center {
            text-align: center;
        }
        
        /* Footer */
        .footer {
            background-color: rgb(20, 3, 68);
            color: white;
            padding: 30px 0;
        }
        
        .footer h5 {
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        
        .footer p {
            margin-bottom: 10px;
            font-size: 0.9rem;
        }
        
        .text-white {
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .col-md-3, .col-md-4, .col-md-6, .col-md-9 {
                width: 100%;
            }
            
            .nav {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .nav-item {
                margin-left: 0;
                margin-bottom: 10px;
            }
        }




        /* menu de la parte izquierda */
        .menu-container {
            font-family: Arial, sans-serif;
            max-width: 300px;
            margin: 20px;
        }
        
        .menu-title {
            margin-bottom: 15px;
            color: #333;
            font-size: 18px;
            font-weight: bold;
        }
        
        .menu-item {
            margin-bottom: 8px;
        }
        
        .menu-button {
            display: block;
            width: 100%;
            padding: 10px 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            text-decoration: none;
            color: #212529;
            text-align: left;
            font-size: 14px;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        
        .menu-button:hover {
            background-color: #e9ecef;
            border-color: #adb5bd;
        }
        
        .menu-button:active {
            background-color: #dee2e6;
        }
    </style>
</head>
<body>

    <!-- Encabezado -->
    <header class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 d-flex align-items-center">
                    <img src="img/Sinfondo.png" alt="Comercializadora JHP" style="height: 50px; margin-right: 15px;">
                    <h1 class="m-0">Comercializadora JHP</h1>
                </div>
                <div class="col-md-9">
                    <ul class="nav justify-content-end">
                        <li class="nav-item">
                            <a class="nav-link" href="menu_principal.php">Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Cliente/empleados.php">Empleados</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Cliente/proveedores.php">Proveedores</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Cliente/Productos.php">Productos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Cliente/inventario.php">Inventario</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Cliente/venta.php">Ventas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Cliente/reporte.php">Reportes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Cliente/perfiles.php">Perfiles</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Cliente/venta.php">Ayuda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Cliente/servicios.php">Servicios</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="Servidor/salir.php">Salir</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenido principal -->
    <main class="container my-5">
        <div class="row">
            <div class="col-md-3">
                <!-- Menú lateral -->
                <div class="sidebar-menu">
                    <div class="search-box mb-4">
                        <h5 class="mb-3">BUSCAR PRODUCTO</h5>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Ingresa producto">
                            <button class="btn btn-orange" type="button">
                                Buscar
                            </button>
                        </div>
                    </div>

                    <!---MENU USUARIO--->
                    <div class="mb-4">
                        <h5>EMPLEADO</h5>

                        <div class="menu-item">
                             <a class="menu-button" href="Clienteempleados.php">Empleados</a>
                        </div>

                        <div class="menu-item">
                            <a class="menu-button" href="Cliente/Productos.php">Productos</a>
                        </div>

                        <div class="menu-item">
                            <a class="menu-button" href="Cliente/inventario.php">Inventario</a>
                        </div>
                        
                        <div class="menu-item">
                            <a class="menu-button" href="Cliente/venta.php">Ventas</a>
                        </div>

                        <div class="menu-item">
                            <a class="menu-button" href="Cliente/compras.php">Compras</a>
                        </div>

                        <div class="menu-item">
                            <a class="menu-button" href="Cliente/reporte.php">Reportes</a>
                        </div>

                        <div class="menu-item">
                            <a class="menu-button" href="Cliente/perfiles.php">Perfiles</a>
                        </div>

                        <div class="menu-item">
                            <a class="menu-button" href="Cliente/ayuda.php">Ayuda</a>
                        </div>
                    </div>

                    <div class="mb-4">
                        <!---menu de caja--->
                        <h5>DINERO EN CAJA</h5>
                        <div class="menu-item">
                            EFECTIVO
                        </div>
                       
                        <div class="menu-item">
                            Reportes
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5>COTIZACIONES</h5>
                        <div class="menu-item">
                            Nueva Cotización
                        </div>
                    </div>

                    <div>
                        <h5>USUARIO</h5>
                        <div class="menu-item">
                            Usuario
                        </div>
                        <div class="menu-item">
                            Configuración
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="info-box">
                    <h3>Bienvenido</h3>
                    <p class="mb-0">Usuario: <?php echo $_SESSION['username']; ?></p>
                </div>

                <h3 class="section-title"> MENU PRINCIPAL</h3>
                
                <div class="row">
                    <!-- Producto 1 -->
                    <div class="col-md-4">
                        <div class="card card-product">
                            <img src="img/producto1.png" class="card-img-top" alt="Motos">
                            <div class="card-body">
                                <h5 class="card-title">Motos</h5>
                                <p class="card-text">Variedad de motocicletas y accesorios.</p>
                                <a href="#" class="btn btn-orange">Ir</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Producto 2 -->
                    <div class="col-md-4">
                        <div class="card card-product">
                            <img src="img/producto2.png" class="card-img-top" alt="Refacciones">
                            <div class="card-body">
                                <h5 class="card-title">Refacciones</h5>
                                <p class="card-text">Todo tipo de repuestos y piezas.</p>
                                <a href="#" class="btn btn-orange">Ir</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Producto 3 -->
                    <div class="col-md-4">
                        <div class="card card-product">
                            <img src="img/producto3.png" class="card-img-top" alt="Productos">
                            <div class="card-body">
                                <h5 class="card-title">Inventario</h5>
                                <p class="card-text">registro productos.</p>
                                <a href="#" class="btn btn-orange">Ir</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Producto 4 -->
                    <div class="col-md-4">
                        <div class="card card-product">
                            <img src="img/producto4.png" class="card-img-top" alt="Accesorios">
                            <div class="card-body">
                                <h5 class="card-title">CITAS</h5>
                                <p class="card-text">realiza nueva citas</p>
                                <a href="#" class="btn btn-orange">Ir</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Producto 5 -->
                    <div class="col-md-4">
                        <div class="card card-product">
                            <img src="img/producto5.png" class="card-img-top" alt="Herramientas">
                            <div class="card-body">
                                <h5 class="card-title">EMPLEADOS</h5>
                                <p class="card-text">Roles y registro.</p>
                                <a href="#" class="btn btn-orange">Ir</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Consulta de precio</h5>
                            </div>
                            <div class="card-body">
                                <form>
                                    <div class="mb-3">
                                        <label>Ingrese nombre</label>
                                        <input type="text" class="form-control" placeholder="Ingresa producto">
                                    </div>
                                    <button type="submit" class="btn btn-orange w-100">Consulta precio</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Resumen de Venta</h5>
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Cant.</th>
                                            <th>Precio</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="3" class="text-center">Sin ventas</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="2">Total:</th>
                                            <th>$0.00</th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <button class="btn btn-orange w-100">Realizar Venta</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Pie de página -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Comercializadora JHP</h5>
                    <p>motocicletas y refacciones</p>
                </div>
                <div class="col-md-4">
                    <h5>Contacto</h5>
                    <p>Correo:<br>
                    Teléfono: 248 000 0000</p>
                </div>
                <div class="col-md-4">
                    <h5>Desarrollado por</h5>
                    <p>Alexa<br>
                    2025</p>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 text-center">
                    <p class="m-0">© 2023 DINAMO. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>