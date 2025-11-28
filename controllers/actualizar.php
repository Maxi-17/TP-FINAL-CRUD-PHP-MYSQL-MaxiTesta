<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (empty($_POST['id']) || empty($_POST['nombre']) || empty($_POST['precio']) || empty($_POST['cantidad'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Todos los campos obligatorios tienen que ser completados'
        ]);
        exit;
    }
    
    $id = intval($_POST['id']);
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = floatval($_POST['precio']);
    $cantidad = intval($_POST['cantidad']);
    
    try {
        $query = "UPDATE productos 
                  SET nombre = :nombre, 
                      descripcion = :descripcion, 
                      precio = :precio, 
                      cantidad = :cantidad 
                  WHERE id = :id";
        
        $stmt = $conexion->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':cantidad', $cantidad);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Producto actualizado exitossamente'
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'message' => 'Sin cambios (los datos eran los mismos)'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'No se pudo actualizar el producto'
            ]);
        }
        
    } catch(PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al actualizar producto: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Metodo no permitido'
    ]);
}
?>