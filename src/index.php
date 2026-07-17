<?php

$conexion = new mysqli(
    "mysql",
    "usuario_app",
    "clave123",
    "hola_mundo"
);

if ($conexion->connect_error) {
    die("Error de conexión con MySQL: " . $conexion->connect_error);
}

echo "<h1>Hola Mundo</h1>";
echo "<p>La aplicación se conectó correctamente a MySQL usando Docker Compose.</p>";

$conexion->close();
?>