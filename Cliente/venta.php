<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DINAMO - Sistema de Ventas</title>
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
        
        /* Formulario de productos */
        .product-input {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .product-input input, .product-input select {
            flex: 1;
            min-width: 150px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        .product-input button {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        
        .product-input button:hover {
            background-color: #c0392b;
        }
        
        /* Tabla de productos */
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .products-table th, .products-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .products-table th {
            background-color: #ecf0f1;
            font-weight: 600;
        }
        
        .products-table tr:hover {
            background-color: #f9f9f9;
        }
        
        .quantity-input, .price-input {
            width: 80px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: center;
        }
        
        .delete-btn {
            color: #e74c3c;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        
        /* Sección total */
        .total-section {
            background-color: #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: right;
        }
        
        .total-amount {
            font-size: 24px;
            font-weight: bold;
            color: #e74c3c;
            margin-top: 5px;
        }
        
        /* Botones de acción */
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            justify-content: flex-end;
        }
        
        .action-buttons button {
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s;
        }
        
        .complete-sale {
            background-color: #27ae60;
            color: white;
            border: none;
        }
        
        .complete-sale:hover {
            background-color: #219653;
        }
        
        .cancel-sale {
            background-color: #e74c3c;
            color: white;
            border: none;
        }
        
        .cancel-sale:hover {
            background-color: #c0392b;
        }
        
        .print-ticket {
            background-color: #3498db;
            color: white;
            border: none;
        }
        
        .print-ticket:hover {
            background-color: #2980b9;
        }
        
        .print-ticket:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background-color: #95a5a6;
        }
        
        /* Footer */
        .footer {
            background-color: rgb(20, 3, 68);
            color: white;
            text-align: center;
            padding: 15px 0;
            margin-top: auto;
        }
        
        /* Alertas */
        .alert-container {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 1050;
            max-width: 400px;
        }
        
        /* Ticket de venta */
        .ticket {
            display: none;
            background-color: white;
            padding: 20px;
            border: 2px dashed #ccc;
            max-width: 300px;
            margin: 20px auto;
            font-family: 'Courier New', monospace;
        }
        
        .ticket-header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        .ticket-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .ticket-total {
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
            font-weight: bold;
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
            
            .product-input {
                flex-direction: column;
                gap: 10px;
            }
            
            .product-input input, 
            .product-input select,
            .product-input button {
                width: 100%;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .action-buttons button {
                width: 100%;
            }
        }
        
        @media print {
            body * {
                visibility: hidden;
            }
            .ticket, .ticket * {
                visibility: visible;
            }
            .ticket {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: 100%;
                border: none;
                box-shadow: none;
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
                <h2>Venta</h2>
                
                <div class="product-input">
                    <select id="product-code">
                        <option value="">Seleccione un producto</option>
                        <!-- Los productos se cargarán dinámicamente con JavaScript -->
                    </select>
                    <input type="number" placeholder="Cantidad" id="product-quantity" min="1" value="1">
                    <input type="date" id="sale-date">
                    <button id="add-product">
                        <i class="fas fa-plus me-1"></i> Agregar Venta
                    </button>
                </div>
                
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio Unitario</th>
                            <th>Total</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody id="products-list">
                        <tr>
                            <td colspan="6" style="text-align: center;">No hay productos agregados</td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="total-section">
                    <div>Total de la Venta:</div>
                    <div class="total-amount">$0.00</div>
                </div>
                
                <div class="action-buttons">
                    <button class="complete-sale" id="btn-finalizar">
                        <i class="fas fa-check me-1"></i> Finalizar Venta
                    </button>
                    <button class="cancel-sale" id="btn-cancelar">
                        <i class="fas fa-times me-1"></i> Cancelar Venta
                    </button>
                    <button class="print-ticket" id="btn-ticket" disabled>
                        <i class="fas fa-receipt me-1"></i> Generar Ticket
                    </button>
                </div>
            </div>
            
            <!-- Ticket de venta (oculto por defecto) -->
            <div class="ticket" id="ticket">
                <div class="ticket-header">
                    <h3>DINAMO</h3>
                    <p>Sistema de Ventas</p>
                    <p id="ticket-fecha"></p>
                    <p>Ticket de Venta</p>
                </div>
                <div id="ticket-items">
                    <!-- Los items del ticket se generarán dinámicamente -->
                </div>
                <div class="ticket-total">
                    <div class="ticket-item">
                        <span>TOTAL:</span>
                        <span id="ticket-total">$0.00</span>
                    </div>
                </div>
                <div style="text-align: center; margin-top: 15px;">
                    <p>¡Gracias por su compra!</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>Sistema de Ventas &copy; 2023</p>
    </div>

    <script>
        // Datos de ejemplo para productos
        const productos = [
            { codigo: "MOTO-001", nombre: "Motocicleta hitlós", precio: 27000.00 },
            { codigo: "BICI-001", nombre: "Bicicleta Montaña", precio: 8500.50 },
            { codigo: "CASC-001", nombre: "Casco Deportivo", precio: 1200.00 },
            { codigo: "GUAN-001", nombre: "Guantes Motociclista", precio: 650.75 },
            { codigo: "LLAN-001", nombre: "Llanta Motocicleta", precio: 800.00 },
            { codigo: "ACEI-001", nombre: "Aceite Motor", precio: 150.00 }
        ];

        // Array para almacenar los productos de la venta actual
        let ventaActual = [];
        let ventaFinalizada = false;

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

        // Función para cargar productos en el select
        function cargarProductos() {
            const selectProducto = document.getElementById('product-code');
            selectProducto.innerHTML = '<option value="">Seleccione un producto</option>';
            
            productos.forEach(producto => {
                const option = document.createElement('option');
                option.value = producto.codigo;
                option.textContent = `${producto.codigo} - ${producto.nombre} - $${producto.precio.toFixed(2)}`;
                option.setAttribute('data-precio', producto.precio);
                option.setAttribute('data-nombre', producto.nombre);
                selectProducto.appendChild(option);
            });
        }

        // Función para agregar producto a la venta
        function agregarProducto() {
            if (ventaFinalizada) {
                mostrarAlerta('No puede agregar productos a una venta ya finalizada.', 'error');
                return;
            }
            
            const codigoSelect = document.getElementById('product-code');
            const cantidadInput = document.getElementById('product-quantity');
            const fechaInput = document.getElementById('sale-date');
            
            const codigo = codigoSelect.value;
            const cantidad = parseInt(cantidadInput.value);
            const fecha = fechaInput.value;
            
            if (!codigo) {
                mostrarAlerta('Por favor seleccione un producto.', 'error');
                return;
            }
            
            if (!cantidad || cantidad < 1) {
                mostrarAlerta('Por favor ingrese una cantidad válida.', 'error');
                return;
            }
            
            if (!fecha) {
                mostrarAlerta('Por favor seleccione una fecha.', 'error');
                return;
            }
            
            const productoSeleccionado = codigoSelect.options[codigoSelect.selectedIndex];
            const precio = parseFloat(productoSeleccionado.getAttribute('data-precio'));
            const nombre = productoSeleccionado.getAttribute('data-nombre');
            const total = precio * cantidad;
            
            // Agregar producto a la venta actual
            ventaActual.push({
                codigo: codigo,
                nombre: nombre,
                cantidad: cantidad,
                precio: precio,
                total: total,
                fecha: fecha
            });
            
            // Actualizar la tabla
            actualizarTablaVenta();
            
            // Limpiar formulario (excepto la fecha)
            codigoSelect.value = '';
            cantidadInput.value = '1';
            
            // Habilitar botón de ticket si hay productos
            document.getElementById('btn-ticket').disabled = ventaActual.length === 0;
            
            mostrarAlerta('Producto agregado a la venta.', 'success');
        }

        // Función para actualizar la tabla de venta
        function actualizarTablaVenta() {
            const tbody = document.getElementById('products-list');
            tbody.innerHTML = '';
            
            if (ventaActual.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No hay productos agregados</td></tr>';
                document.querySelector('.total-amount').textContent = '$0.00';
                return;
            }
            
            let totalVenta = 0;
            
            ventaActual.forEach((producto, index) => {
                const row = tbody.insertRow();
                row.innerHTML = `
                    <td>${producto.codigo}</td>
                    <td>${producto.nombre}</td>
                    <td>${producto.cantidad}</td>
                    <td>$${producto.precio.toFixed(2)}</td>
                    <td>$${producto.total.toFixed(2)}</td>
                    <td>
                        <button class="delete-btn" data-index="${index}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                
                totalVenta += producto.total;
            });
            
            // Actualizar total
            document.querySelector('.total-amount').textContent = `$${totalVenta.toFixed(2)}`;
            
            // Agregar event listeners a los botones de eliminar
            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (ventaFinalizada) {
                        mostrarAlerta('No puede modificar una venta ya finalizada.', 'error');
                        return;
                    }
                    
                    const index = parseInt(this.getAttribute('data-index'));
                    ventaActual.splice(index, 1);
                    actualizarTablaVenta();
                    mostrarAlerta('Producto eliminado de la venta.', 'success');
                });
            });
        }

        // Función para finalizar la venta
        function finalizarVenta() {
            if (ventaActual.length === 0) {
                mostrarAlerta('No hay productos en la venta.', 'error');
                return;
            }
            
            if (ventaFinalizada) {
                mostrarAlerta('La venta ya ha sido finalizada.', 'error');
                return;
            }
            
            ventaFinalizada = true;
            mostrarAlerta('Venta finalizada exitosamente. Puede generar el ticket.', 'success');
            
            // Deshabilitar botones de agregar y finalizar
            document.getElementById('add-product').disabled = true;
            document.getElementById('btn-finalizar').disabled = true;
            document.getElementById('btn-cancelar').disabled = true;
        }

        // Función para cancelar la venta
        function cancelarVenta() {
            if (ventaFinalizada) {
                mostrarAlerta('No puede cancelar una venta ya finalizada.', 'error');
                return;
            }
            
            if (confirm('¿Está seguro de que desea cancelar la venta? Se perderán todos los productos agregados.')) {
                ventaActual = [];
                actualizarTablaVenta();
                document.getElementById('btn-ticket').disabled = true;
                mostrarAlerta('Venta cancelada.', 'success');
            }
        }

        // Función para generar el ticket
        function generarTicket() {
            if (ventaActual.length === 0) {
                mostrarAlerta('No hay productos en la venta.', 'error');
                return;
            }
            
            if (!ventaFinalizada) {
                mostrarAlerta('Debe finalizar la venta antes de generar el ticket.', 'error');
                return;
            }
            
            const ticket = document.getElementById('ticket');
            const ticketItems = document.getElementById('ticket-items');
            const ticketTotal = document.getElementById('ticket-total');
            const ticketFecha = document.getElementById('ticket-fecha');
            
            // Limpiar items anteriores
            ticketItems.innerHTML = '';
            
            // Calcular total
            let totalVenta = 0;
            
            // Agregar items al ticket
            ventaActual.forEach(producto => {
                const itemDiv = document.createElement('div');
                itemDiv.className = 'ticket-item';
                itemDiv.innerHTML = `
                    <span>${producto.nombre}</span>
                    <span>$${producto.total.toFixed(2)}</span>
                `;
                ticketItems.appendChild(itemDiv);
                
                // Item detallado
                const detalleDiv = document.createElement('div');
                detalleDiv.style.fontSize = '12px';
                detalleDiv.innerHTML = `
                    ${producto.cantidad} x $${producto.precio.toFixed(2)}
                `;
                ticketItems.appendChild(detalleDiv);
                
                totalVenta += producto.total;
            });
            
            // Actualizar total y fecha
            ticketTotal.textContent = `$${totalVenta.toFixed(2)}`;
            ticketFecha.textContent = new Date().toLocaleString();
            
            // Mostrar ticket
            ticket.style.display = 'block';
            
            // Imprimir ticket
            window.print();
            
            // Ocultar ticket después de imprimir
            setTimeout(() => {
                ticket.style.display = 'none';
            }, 100);
        }

        // Inicialización cuando el DOM está listo
        document.addEventListener('DOMContentLoaded', function() {
            // Cargar productos en el select
            cargarProductos();
            
            // Establecer fecha actual por defecto
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('sale-date').value = today;
            
            // Event listeners
            document.getElementById('add-product').addEventListener('click', agregarProducto);
            document.getElementById('btn-finalizar').addEventListener('click', finalizarVenta);
            document.getElementById('btn-cancelar').addEventListener('click', cancelarVenta);
            document.getElementById('btn-ticket').addEventListener('click', generarTicket);
        });
    </script>
</body>
</html>