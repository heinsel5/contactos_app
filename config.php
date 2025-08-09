<?php
// config.php - Configuración centralizada de base de datos
$host = 'localhost';        
$dbname = 'contactos_app';  
$username = 'root';         
$password = '123456';             

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Error de conexion: " . $e->getMessage());
}
?>