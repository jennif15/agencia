<?php
$conexion = new mysqli("localhost", "root", "", "viajesdb");
if ($conexion->connect_errno) {
    echo "Error en la conexión: " . $conexion->connect_error;
    exit();
}
?>
