<?php
session_start();

if (isset($_SESSION['usuario'])) {
    echo "¡Bienvenido/a, " . htmlspecialchars($_SESSION['usuario']) . "!";
} else {
    echo "No has iniciado sesión.";
}

echo '<br><a href="pagina2.php">Ir a la página 2</a>';

?>