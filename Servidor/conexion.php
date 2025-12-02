<?php
// Configuración de conexión a la base de datos
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "jhp";

// Crear conexión
$conn = new mysqli($servidor, $usuario, $contrasena, $base_datos);

// Verificar la conexión
if ($conn->connect_error) {
    die(json_encode([
        'success' => false, 
        'error' => 'Conexión fallida: ' . $conn->connect_error
    ]));
}

// Establecer charset UTF-8
$conn->set_charset("utf8mb4");
?>