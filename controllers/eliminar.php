<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (empty($_POST['id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'ID del producto no proporcionado'
        ]);
        exit;
    }
    
    $id = intval($_POST['id']);
    
    try {        
        $query = "DELETE FROM productos WHERE id = :id";
        
        $stmt = $conexion->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Producto eliminado exitosamente'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'No se encontro el producto con ese ID'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'No se pudo eliminar el producto'
            ]);
        }
        
    } catch(PDOException $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Error al eliminar producto: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido'
    ]);
}
?>