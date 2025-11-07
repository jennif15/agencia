<?php
$conexion = new mysqli("localhost", "root", "", "viajesdb");
if ($conexion->connect_errno) {
    die("Error: " . $conexion->connect_error);
}

$id = $_GET['id'];
$result = $conexion->query("SELECT * FROM cotizaciones WHERE id = $id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ticket de Viaje</title>
<link rel="stylesheet" href="stilos.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<style>
body { background: #010101ff; font-family: 'Poppins', sans-serif; }
.ticket {
  background: #000000ff;
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  max-width: 700px;
  margin: 50px auto;
}
h2 { color: #007bff; text-align: center; }
.btns { display: flex; justify-content: center; gap: 20px; margin-top: 25px; }
</style>
</head>
<body>

<div class="ticket" id="ticket">
  <h2> Ticket de Viaje</h2>
  <hr>
  <p><strong>Nombre:</strong> <?= htmlspecialchars($row['nombre']) ?></p>
  <p><strong>Destino:</strong> <?= htmlspecialchars($row['destino']) ?></p>
  <p><strong>Personas:</strong> <?= $row['personas'] ?></p>
  <p><strong>Niños:</strong> <?= $row['ninos'] ?></p>
  <p><strong>Hotel:</strong> <?= htmlspecialchars($row['hotel']) ?></p>
  <p><strong>Tour:</strong> <?= htmlspecialchars($row['tour']) ?></p>
  <p><strong>Días:</strong> <?= $row['dias'] ?></p>
  <p><strong>Tipo de viaje:</strong> <?= htmlspecialchars($row['tipo_viaje']) ?></p>
  <hr>
  <p><strong>Subtotal:</strong> $<?= number_format($row['subtotal'], 2) ?></p>
  <p><strong>IVA (16%):</strong> $<?= number_format($row['iva'], 2) ?></p>
  <p><strong>Total:</strong> <span style="color:#007bff; font-size:18px;">$<?= number_format($row['total'], 2) ?></span></p>
  <hr>
    <p style="text-align:center;">¡Gracias por elegirnos para tu viaje!</p>
</div>

<div class="btns">
  <button class="btn btn-danger" onclick="descargarPDF()"> Descargar PDF</button>
  <a href="index.html" class="btn btn-secondary">🏠 Volver al Inicio</a>
</div>

<script>
function descargarPDF() {
  const elemento = document.getElementById('ticket');
  const opciones = {
    margin: 0.5,
    filename: 'ticket_viaje.pdf',
    image: { type: 'jpeg', quality: 0.98 },
    html2canvas: { scale: 2 },
    jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
  };
  html2pdf().set(opciones).from(elemento).save();
}
</script>

</body>
</html>
