<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DINAMO - Compras</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>


        {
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

        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .table th {
            background-color: #f1f1f1;
        }

        .total-box {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            font-weight: bold;
        }
        .navbar-dinamo {
            background-color: #343a40;
            padding: 0.5rem 1rem;
        }
        .navbar-dinamo .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.5rem 1rem;
            transition: all 0.3s;
        }
        .navbar-dinamo .nav-link:hover {
            color: white;
            background-color: rgb(20, 3, 68);
        }
        .navbar-dinamo .nav-link.active {
            color: white;
            font-weight: bold;
            border-bottom: 2px solid white;
        }
    </style>
</head>
<body>
    <!-- Menú de navegación -->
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

    <div class="container-fluid py-2">
        <div class="row mb-3">
            <div class="col-12">
                <a href="menu.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Regresar al Menú
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-cart-plus me-2"></i>Productos Disponibles</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Marca</th>
                                        <th>Modelo</th>
                                        <th>Precio</th>
                                        <th>Cantidad</th>
                                        <th>Agregar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Ejemplo de datos de productos (en un caso real esto vendría de una base de datos)
                                    $productos = array(
                                        array("Laptop", "HP", "Pavilion 15", 12000.00),
                                        array("Smartphone", "Samsung", "Galaxy S21", 8999.99),
                                        array("Televisor", "LG", "OLED 55\"", 15999.50),
                                        array("Impresora", "Epson", "L3150", 3499.00)
                                    );

                                    foreach ($productos as $producto) {
                                        echo "<tr>";
                                        echo "<td>" . $producto[0] . "</td>";
                                        echo "<td>" . $producto[1] . "</td>";
                                        echo "<td>" . $producto[2] . "</td>";
                                        echo "<td>$" . number_format($producto[3], 2) . "</td>";
                                        echo "<td><input type='number' class='form-control' value='1' min='1' style='width: 70px;'></td>";
                                        echo "<td><button class='btn btn-sm btn-success'><i class='fas fa-plus'></i> Agregar</button></td>";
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
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0"><i class="fas fa-shopping-basket me-2"></i>Carrito de Compras</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Precio</th>
                                        <th>Total</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="carrito">
                                    <!-- Aquí se agregarán los productos dinámicamente -->
                                    <tr>
                                        <td colspan="5" class="text-center">No hay productos agregados</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="total-box text-end mt-3">
                            <h5>Total: <span id="total">$0.00</span></h5>
                        </div>
                        <div class="d-grid gap-2 mt-3">
                            <button class="btn btn-success">
                                <i class="fas fa-cash-register me-1"></i> Realizar Compra
                            </button>
                            <button class="btn btn-secondary">
                                <i class="fas fa-receipt me-1"></i> Imprimir Ticket
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script básico para manejar el carrito (deberías implementar uno más completo)
        document.querySelectorAll('.btn-success').forEach(btn => {
            btn.addEventListener('click', function() {
                const row = this.closest('tr');
                const producto = row.cells[0].textContent;
                const marca = row.cells[1].textContent;
                const modelo = row.cells[2].textContent;
                const precio = parseFloat(row.cells[3].textContent.replace('$', ''));
                const cantidad = parseInt(row.querySelector('input').value);
                const total = precio * cantidad;
                
                // Agregar al carrito
                const carrito = document.getElementById('carrito');
                
                if (carrito.rows.length === 1 && carrito.rows[0].cells[0].colSpan === 5) {
                    carrito.innerHTML = '';
                }
                
                const newRow = carrito.insertRow();
                newRow.innerHTML = `
                    <td>${producto} (${marca} ${modelo})</td>
                    <td>${cantidad}</td>
                    <td>$${precio.toFixed(2)}</td>
                    <td>$${total.toFixed(2)}</td>
                    <td><button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></td>
                `;
                
                // Actualizar total
                actualizarTotal();
                
                // Agregar evento para eliminar
                newRow.querySelector('.btn-danger').addEventListener('click', function() {
                    this.closest('tr').remove();
                    if (carrito.rows.length === 0) {
                        carrito.innerHTML = '<tr><td colspan="5" class="text-center">No hay productos agregados</td></tr>';
                    }
                    actualizarTotal();
                });
            });
        });
        
        function actualizarTotal() {
            let total = 0;
            document.querySelectorAll('#carrito tr').forEach(row => {
                if (row.cells.length === 5) {
                    const totalProducto = parseFloat(row.cells[3].textContent.replace('$', ''));
                    total += totalProducto;
                }
            });
            document.getElementById('total').textContent = `$${total.toFixed(2)}`;
        }
    </script>
</body>
</html>