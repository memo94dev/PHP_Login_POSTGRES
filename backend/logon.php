<?php
require_once 'conexion.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usuario'], $_POST['contrasena'])) {
    $usuario = trim($_POST['usuario']);
    $contrasena = trim($_POST['contrasena']);

    // Hashear la contraseña
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    try {
        // Insertar el nuevo usuario en la base de datos
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, contrasena) VALUES (:usuario, :contrasena)");
        $stmt->execute([
            'usuario' => $usuario,
            'contrasena' => $hash
        ]);

        echo "Usuario registrado correctamente.<br>";
        echo "Bienvenido/a, " . htmlspecialchars($usuario) . "!";
        //header("Location: login.html");
        exit;
    } catch (PDOException $e) {
        error_log("Error al registrar usuario: " . $e->getMessage());
        echo "Hubo un problema al registrar el usuario.";
    }
} else {
    echo "Acceso no autorizado.";
}
?>