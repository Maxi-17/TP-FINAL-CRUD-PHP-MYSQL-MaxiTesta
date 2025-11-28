<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (empty($_POST['nombre']) || empty($_POST['precio']) || empty($_POST['cantidad'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Todos los campos obligatorios tienen que ser completados'
        ]);
        exit;
    }
        
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = floatval($_POST['precio']);
    $cantidad = intval($_POST['cantidad']);
    
    try {        
        $query = "INSERT INTO productos (nombre, descripcion, precio, cantidad) 
                  VALUES (:nombre, :descripcion, :precio, :cantidad)";
        
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':cantidad', $cantidad);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Producto creado exitosamente',
                'id' => $conexion->lastInsertId()
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'No se pudo crear el producto'
            ]);
        }
        
    } catch(PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al crear producto: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Metodo no permitido'
    ]);
}
?>