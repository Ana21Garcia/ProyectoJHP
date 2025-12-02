<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DINAMO - Inventario</title>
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
        
        .stock-bajo {
            color: #dc3545;
            font-weight: 500;
        }
        
        .stock-medio {
            color: #ffc107;
            font-weight: 500;
        }
        
        .stock-alto {
            color: #28a745;
            font-weight: 500;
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

    <div class="container mt-4">
        <div class="header-actions">
            <a href="../menu_principal.php" class="btn-return">
                <i class="fas fa-arrow-left"></i>Regresar al Menú
            </a>
            <h2 class="page-title">Inventario</h2>
            <div style="width: 140px;"></div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-boxes me-2"></i>Inventario General</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Producto</th>
                                        <th>Categoría</th>
                                        <th>Proveedor</th>
                                        <th>Stock Actual</th>
                                        <th>Stock Mínimo</th>
                                        <th>Ubicación</th>
                                        <th>Estado Stock</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>MOT-001</td>
                                        <td>Aceite Motul 10W-40</td>
                                        <td>Lubricantes</td>
                                        <td>Proveedor A</td>
                                        <td>15</td>
                                        <td>10</td>
                                        <td>Estante A1</td>
                                        <td><span class="stock-alto">Alto</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit" title="Editar producto">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn-action btn-delete" title="Eliminar producto">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>MOT-002</td>
                                        <td>Filtro de Aire Honda</td>
                                        <td>Filtros</td>
                                        <td>Proveedor B</td>
                                        <td>8</td>
                                        <td>5</td>
                                        <td>Estante B2</td>
                                        <td><span class="stock-medio">Medio</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit" title="Editar producto">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn-action btn-delete" title="Eliminar producto">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>MOT-003</td>
                                        <td>Pastillas de Freno Delanteras</td>
                                        <td>Frenos</td>
                                        <td>Proveedor C</td>
                                        <td>3</td>
                                        <td>8</td>
                                        <td>Estante C3</td>
                                        <td><span class="stock-bajo">Bajo</span></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit" title="Editar producto">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn-action btn-delete" title="Eliminar producto">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-plus-circle me-2"></i>Agregar Producto al Inventario</h5>
                    </div>
                    <div class="card-body">
                        <form action="agregar_inventario.php" method="POST">
                            <div class="mb-3">
                                <label for="producto" class="form-label">Producto</label>
                                <select class="form-control" id="producto" name="producto" required>
                                    <option value="">Seleccionar producto...</option>
                                    <option value="1">Aceite Motul 10W-40</option>
                                    <option value="2">Filtro de Aire Honda</option>
                                    <option value="3">Pastillas de Freno</option>
                                    <option value="4">Cadena DID 520</option>
                                    <option value="5">Batería Yuasa 12V</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="cantidad" class="form-label">Cantidad</label>
                                <input type="number" class="form-control" id="cantidad" name="cantidad" required>
                            </div>
                            <div class="mb-3">
                                <label for="ubicacion" class="form-label">Ubicación en Almacén</label>
                                <input type="text" class="form-control" id="ubicacion" name="ubicacion" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Agregar al Inventario
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>