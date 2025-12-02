<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DINAMO - Inventario de Productos</title>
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
        
        .filtros {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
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

    <div class="container mt-4">


        <div class="header-actions">
            <a href="../menu_principal.php" class="btn-return">
                <i class="fas fa-arrow-left"></i>Regresar al Menú
            </a>

            <div style="width: 140px;"></div> 
        </div>

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0"><i class="fas fa-boxes me-2"></i>Stock de Productos</h5>
            </div>
            <div class="card-body">
                <!-- Filtros -->
                <div class="filtros">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <input type="text" class="form-control" placeholder="Buscar producto...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-control">
                                <option>Todas las categorías</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control">
                                <option>Todas las marcas</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-primary w-100">Filtrar</button>
                        </div>
                    </div>
                </div>

                <!-- Tabla de inventario -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Marca</th>
                                <th>Modelo</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Ubicación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>PROD001</td>
                                <td>Laptop</td>
                                <td>HP</td>
                                <td>Pavilion 15</td>
                                <td>$12.000.00</td>
                                <td>5</td>
                                <td>A1-02</td>
                                <td><i class="fas fa-check text-success"></i></td>
                            </tr>
                            <tr>
                                <td>PROD002</td>
                                <td>Smartphone</td>
                                <td>Samsung</td>
                                <td>Galaxy S21</td>
                                <td>$8,999.99</td>
                                <td>12</td>
                                <td>B3-05</td>
                                <td><i class="fas fa-check text-success"></i></td>
                            </tr>
                            <tr>
                                <td>PROD003</td>
                                <td>Television</td>
                                <td>LG</td>
                                <td>OLED SS*</td>
                                <td>$15,999.50</td>
                                <td>3</td>
                                <td>C2-01</td>
                                <td><i class="fas fa-check text-success"></i></td>
                            </tr>
                            <tr>
                                <td>PROD004</td>
                                <td>Impresora</td>
                                <td>Epson</td>
                                <td>L3150</td>
                                <td>$3,499.00</td>
                                <td>0</td>
                                <td>A2-04</td>
                                <td><i class="fas fa-check text-success"></i></td>
                            </tr>
                            <tr>
                                <td>PROD005</td>
                                <td>Tablet</td>
                                <td>Samsung</td>
                                <td>Tab A7</td>
                                <td>$4,599.00</td>
                                <td>1</td>
                                <td>B1-03</td>
                                <td><i class="fas fa-check text-success"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>