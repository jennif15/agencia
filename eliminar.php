<?php
include("conexion.php");
$id = $_GET['id'];
$conexion->query("DELETE FROM cotizaciones WHERE id=$id");
header("Location: registros.php");
exit();
?>
