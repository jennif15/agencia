<?php
include("conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$destino = $_POST['destino'];
$personas = $_POST['personas'];
$ninos = $_POST['ninos'];
$hotel = $_POST['hotel'];
$tour = $_POST['tour'];
$dias = $_POST['dias'];
$tipo_viaje = $_POST['tipo_viaje'];

$precio_base = 1000;
$subtotal = $precio_base * $personas * $dias;

if ($ninos > 0) $subtotal -= ($subtotal * (0.07 * $ninos));
if ($tipo_viaje == "Redondo") $subtotal -= ($subtotal * 0.12);

$iva = $subtotal * 0.16;
$total = $subtotal + $iva;

$conexion->query("UPDATE cotizaciones SET 
nombre='$nombre', destino='$destino', personas=$personas, ninos=$ninos, hotel='$hotel', tour='$tour', dias=$dias, tipo_viaje='$tipo_viaje',
subtotal=$subtotal, iva=$iva, total=$total WHERE id=$id");

header("Location: registros.php");
exit();
?>
