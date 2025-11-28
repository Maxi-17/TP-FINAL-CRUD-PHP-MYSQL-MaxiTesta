<?php
require_once '../config/database.php';

try {    
    $query = "SELECT * FROM productos ORDER BY id DESC";
    $stmt = $conexion->prepare($query);
    $stmt->execute();
        
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $productos
    ]);
    
} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al leer productos: ' . $e->getMessage()
    ]);
}
?>