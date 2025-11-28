<?php
// Datos de conexion
$host = 'localhost';
$port = '3306'; 
$dbname = 'crud_simple';
$username = 'root';
$password = 'Maxi1792'; 

try {   
    $conexion = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", 
        $username, 
        $password
    );        
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    // Si hay error hay mensaje
    die("Error de conexion: " . $e->getMessage());
}
?>