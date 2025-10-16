<?php
// Datos de conexión
$host = 'localhost';
$port = '5432';
$dbname = 'tarea';
$user = 'postgres';
$password = '123456';

try {
    
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);

    // Configurar errores como excepciones
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log("Error de conexión: " . $e->getMessage());
    die("Error al conectar con la base de datos.");
}
?>