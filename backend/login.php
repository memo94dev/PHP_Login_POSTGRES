<?php
require_once 'conexion.php';

ini_set('session.cookie_httponly', 1);
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario'], $_POST['contrasena'])) {
    $usuario = trim($_POST['usuario']);
    $contrasena = trim($_POST['contrasena']);

    // Consulta segura con PDO
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE nombre = :usuario");
    $stmt->execute(['usuario' => $usuario]);
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    /*
        [
            'id' => 1,
            'nombre' => 'Guillermo',
            'contrasena' => '123456'
        ]
    */

    if ($resultado && password_verify($contrasena, $resultado['contrasena'])) {
        $_SESSION['usuario'] = $usuario;
        session_regenerate_id(true);
        echo "Sesión iniciada correctamente. " . htmlspecialchars($usuario);
        //header("Location: ../frontend/bienvenida.php");
        exit;
    } else {
        echo "Usuario o contraseña incorrectos.";
    }
} else {
    echo "Acceso no autorizado.";
}
?>