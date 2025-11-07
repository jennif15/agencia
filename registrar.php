<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$destino = $_POST['destino'];
$personas = $_POST['personas'];
$ninos = isset($_POST['ninos']) ? $_POST['ninos'] : 0;
$hotel = $_POST['hotel'];
$tour = $_POST['tour'];
$dias = $_POST['dias'];
$fecha_ingreso = $_POST['fecha_ingreso'];
$fecha_salida = $_POST['fecha_salida'];
$tipo_viaje = $_POST['tipo_viaje'];

$precio_base = 1000; 
$subtotal = $precio_base * $personas * $dias;

if ($ninos > 0) {
    $subtotal -= ($subtotal * (0.07 * $ninos)); 
}
if ($tipo_viaje == "Redondo") {
    $subtotal -= ($subtotal * 0.12);
}

$iva = $subtotal * 0.16;
$total = $subtotal + $iva;


$stmt = $conexion->prepare("INSERT INTO cotizaciones 
(nombre, destino, personas, ninos, hotel, tour, dias, fecha_ingreso, fecha_salida, tipo_viaje, subtotal, iva, total)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("ssiiisssssddd",
    $nombre,
    $destino,
    $personas,
    $ninos,
    $hotel,
    $tour,
    $dias,
    $fecha_ingreso,
    $fecha_salida,
    $tipo_viaje,
    $subtotal,
    $iva,
    $total
);

if ($stmt->execute()) {
    $ultimo_id = $conexion->insert_id;
    header("Location: ticket.php?id=$ultimo_id");
    exit();
} else {
    echo "Error al guardar: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
