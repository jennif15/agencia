<?php
include("conexion.php");
$result = $conexion->query("SELECT * FROM cotizaciones ORDER BY id DESC");

// Variables para gráficas
$destinos = [];
$totales = [];
$viajes_redondos = 0;
$viajes_sencillos = 0;
$niños_totales = 0;
$adultos_totales = 0;
$ingresos_por_destino = [];

while($row = $result->fetch_assoc()) {
  $destino = $row['destino'];
  $destinos[] = $destino;
  $totales[] = $row['total'];

  if ($row['tipo_viaje'] == 'Redondo') $viajes_redondos++;
  else $viajes_sencillos++;

  $niños_totales += $row['ninos'];
  $adultos_totales += ($row['personas'] - $row['ninos']);

  if (!isset($ingresos_por_destino[$destino])) {
    $ingresos_por_destino[$destino] = 0;
  }
  $ingresos_por_destino[$destino] += $row['total'];

  $registros[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registros y Gráficas</title>
<link rel="stylesheet" href="stilos.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>

<div class="container">
  <h2> Registros de Cotizaciones</h2>

  <table class="table table-bordered table-striped">
    <thead class="table-primary">
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Destino</th>
        <th>Personas</th>
        <th>Niños</th>
        <th>Hotel</th>
        <th>Tour</th>
        <th>Días</th>
        <th>Tipo de viaje</th>
        <th>Subtotal</th>
        <th>IVA</th>
        <th>Total</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($registros as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['nombre']) ?></td>
        <td><?= htmlspecialchars($r['destino']) ?></td>
        <td><?= $r['personas'] ?></td>
        <td><?= $r['ninos'] ?></td>
        <td><?= htmlspecialchars($r['hotel']) ?></td>
        <td><?= htmlspecialchars($r['tour']) ?></td>
        <td><?= $r['dias'] ?></td>
        <td><?= htmlspecialchars($r['tipo_viaje']) ?></td>
        <td>$<?= number_format($r['subtotal'],2) ?></td>
        <td>$<?= number_format($r['iva'],2) ?></td>
        <td>$<?= number_format($r['total'],2) ?></td>
        <td>
          <a href="editar.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Modificar</a>
          <a href="eliminar.php?id=<?= $r['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este registro?')">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <br><br>
  <center>
  <a href="index.html" class="btn btn-primary btn-volver"> Volver al Inicio</a>
</center>
<br>
<br>
  <hr>
  <h2> Gráficas Estadísticas</h2>

  <canvas id="graf1"></canvas>
  <canvas id="graf2"></canvas>
  <canvas id="graf3"></canvas>
  <canvas id="graf4"></canvas>
  <canvas id="graf5"></canvas>
</div>
<center>
<script>
const destinos = <?= json_encode(array_keys($ingresos_por_destino)) ?>;
const ingresos = <?= json_encode(array_values($ingresos_por_destino)) ?>;

new Chart(document.getElementById('graf1'), {
  type: 'bar',
  data: {
    labels: destinos,
    datasets: [{
      label: 'Ingresos por destino',
      data: ingresos,
      backgroundColor: 'rgba(0, 191, 255, 0.6)',
      borderColor: 'rgba(0, 191, 255, 1)',
      borderWidth: 1
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: true } }
  }
});


new Chart(document.getElementById('graf2'), {
  type: 'bar',
  data: {
    labels: ['Viajes redondos', 'Viajes sencillos'],
    datasets: [{
      label: 'Cantidad de viajes',
      data: [<?= $viajes_redondos ?>, <?= $viajes_sencillos ?>],
      backgroundColor: ['rgba(255, 99, 132, 0.6)','rgba(54, 162, 235, 0.6)'],
      borderColor: ['rgba(255, 99, 132, 1)','rgba(54, 162, 235, 1)'],
      borderWidth: 1
    }]
  },
  options: { responsive: true }
});


new Chart(document.getElementById('graf3'), {
  type: 'bar',
  data: {
    labels: ['Adultos', 'Niños'],
    datasets: [{
      label: 'Cantidad de personas',
      data: [<?= $adultos_totales ?>, <?= $niños_totales ?>],
      backgroundColor: ['rgba(0, 255, 127, 0.6)','rgba(255, 215, 0, 0.6)'],
      borderColor: ['rgba(0, 255, 127, 1)','rgba(255, 215, 0, 1)'],
      borderWidth: 1
    }]
  },
  options: { responsive: true }
});


new Chart(document.getElementById('graf4'), {
  type: 'bar',
  data: {
    labels: destinos,
    datasets: [{
      label: 'Totales de cotización',
      data: <?= json_encode($totales) ?>,
      backgroundColor: 'rgba(123, 104, 238, 0.6)',
      borderColor: 'rgba(123, 104, 238, 1)',
      borderWidth: 1
    }]
  },
  options: { responsive: true }
});


new Chart(document.getElementById('graf5'), {
  type: 'bar',
  data: {
    labels: destinos,
    datasets: [{
      label: 'Comparativa por destino',
      data: ingresos,
      backgroundColor: 'rgba(255, 140, 0, 0.6)',
      borderColor: 'rgba(255, 140, 0, 1)',
      borderWidth: 1
    }]
  },
  options: { responsive: true }
});
</script>
</center>