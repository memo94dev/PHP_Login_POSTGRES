<?php
session_start();

if (isset($_SESSION['usuario'])) {
    echo "¡Bienvenido/a a la página 2, " . htmlspecialchars($_SESSION['usuario']) . "!";
} else {
    echo "No has iniciado sesión.";
}
?>