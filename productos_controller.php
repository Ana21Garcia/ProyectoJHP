<?php
header('Content-Type: application/json');
require_once '../Servidor/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $conexion = new Conexion();
    $conn = $conexion->getConnection();
    
    $accion = $_POST['accion'];
    $response = [];
    
    try {
        switch($accion) {
            case 'obtener':
                $sql = "SELECT idp, nombrep, descripcionp, preciop, marcap, fechap, estadop FROM productos ORDER BY idp DESC";
                $result = $conn->query($sql);
                
                $productos = [];
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $productos[] = $row;
                    }
                    $response = ['success' => true, 'productos' => $productos];
                } else {
                    $response = ['success' => true, 'productos' => []];
                }
                break;
                
            case 'guardar':
                $nombrep = $_POST['nombrep'] ?? '';
                $descripcionp = $_POST['descripcionp'] ?? '';
                $preciop = $_POST['preciop'] ?? 0;
                $marcap = $_POST['marcap'] ?? '';
                $fechap = $_POST['fechap'] ?? '';
                $estadop = $_POST['estadop'] ?? 'Active';
                
                // Validar campos obligatorios
                if (empty($nombrep) || empty($descripcionp) || empty($marcap) || empty($fechap)) {
                    throw new Exception("Todos los campos son obligatorios");
                }
                
                $sql = "INSERT INTO productos (nombrep, descripcionp, preciop, marcap, fechap, estadop) 
                        VALUES (?, ?, ?, ?, ?, ?)";
                
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssdsss", $nombrep, $descripcionp, $preciop, $marcap, $fechap, $estadop);
                
                if ($stmt->execute()) {
                    $response = ['success' => true, 'message' => 'Producto guardado correctamente'];
                } else {
                    throw new Exception("Error al guardar: " . $stmt->error);
                }
                $stmt->close();
                break;
                
            case 'actualizar':
                $idp = $_POST['idp'] ?? 0;
                $nombrep = $_POST['nombrep'] ?? '';
                $descripcionp = $_POST['descripcionp'] ?? '';
                $preciop = $_POST['preciop'] ?? 0;
                $marcap = $_POST['marcap'] ?? '';
                $fechap = $_POST['fechap'] ?? '';
                $estadop = $_POST['estadop'] ?? 'Active';
                
                if ($idp == 0) {
                    throw new Exception("ID de producto no válido");
                }
                
                $sql = "UPDATE productos SET 
                        nombrep = ?, 
                        descripcionp = ?, 
                        preciop = ?, 
                        marcap = ?, 
                        fechap = ?, 
                        estadop = ? 
                        WHERE idp = ?";
                
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssdsssi", $nombrep, $descripcionp, $preciop, $marcap, $fechap, $estadop, $idp);
                
                if ($stmt->execute()) {
                    $response = ['success' => true, 'message' => 'Producto actualizado correctamente'];
                } else {
                    throw new Exception("Error al actualizar: " . $stmt->error);
                }
                $stmt->close();
                break;
                
            case 'eliminar':
                $idp = $_POST['idp'] ?? 0;
                
                if ($idp == 0) {
                    throw new Exception("ID de producto no válido");
                }
                
                $sql = "DELETE FROM productos WHERE idp = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $idp);
                
                if ($stmt->execute()) {
                    $response = ['success' => true, 'message' => 'Producto eliminado correctamente'];
                } else {
                    throw new Exception("Error al eliminar: " . $stmt->error);
                }
                $stmt->close();
                break;
                
            case 'buscar':
                $busqueda = $_POST['busqueda'] ?? '';
                
                $sql = "SELECT idp, nombrep, descripcionp, preciop, marcap, fechap, estadop 
                        FROM productos 
                        WHERE nombrep LIKE ? OR descripcionp LIKE ? OR marcap LIKE ?
                        ORDER BY idp DESC";
                
                $stmt = $conn->prepare($sql);
                $busquedaParam = "%" . $busqueda . "%";
                $stmt->bind_param("sss", $busquedaParam, $busquedaParam, $busquedaParam);
                $stmt->execute();
                $result = $stmt->get_result();
                
                $productos = [];
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $productos[] = $row;
                    }
                    $response = ['success' => true, 'productos' => $productos];
                } else {
                    $response = ['success' => true, 'productos' => [], 'message' => 'No se encontraron productos'];
                }
                $stmt->close();
                break;
                
            default:
                throw new Exception("Acción no válida");
        }
        
    } catch (Exception $e) {
        $response = ['success' => false, 'error' => $e->getMessage()];
    } finally {
        $conexion->closeConnection();
    }
    
    echo json_encode($response);
    exit;
} else {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}
?>