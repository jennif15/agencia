<?php
include("conexion.php");
$id = $_GET['id'];
$result = $conexion->query("SELECT * FROM cotizaciones WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Cotización</title>
<link rel="stylesheet" href="stilos.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h2 class="mb-4 text-center">Editar Cotización</h2>

  <form method="POST" action="guardar_edicion.php">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    <div class="mb-3">
      <label>Nombre completo:</label>
      <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($row['nombre']) ?>" required>
    </div>

    <div class="mb-3">
      <label>Destino:</label>
      <select name="destino" id="destino" class="form-select" required onchange="actualizarOpciones()">
        <option value="">Seleccione destino</option>
        <option value="Cancún" <?= $row['destino']=="Cancún"?"selected":"" ?>>Cancún</option>
        <option value="Ciudad de México" <?= $row['destino']=="Ciudad de México"?"selected":"" ?>>Ciudad de México</option>
        <option value="París" <?= $row['destino']=="París"?"selected":"" ?>>París</option>
        <option value="Tokio" <?= $row['destino']=="Tokio"?"selected":"" ?>>Tokio</option>
        <option value="New York" <?= $row['destino']=="New York"?"selected":"" ?>>New York</option>
        <option value="Roma" <?= $row['destino']=="Roma"?"selected":"" ?>>Roma</option>
        <option value="Londres" <?= $row['destino']=="Londres"?"selected":"" ?>>Londres</option>
        <option value="Tulum" <?= $row['destino']=="Tulum"?"selected":"" ?>>Tulum</option>
        <option value="San Francisco" <?= $row['destino']=="San Francisco"?"selected":"" ?>>San Francisco</option>
        <option value="Barcelona" <?= $row['destino']=="Barcelona"?"selected":"" ?>>Barcelona</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Número de personas:</label>
      <input type="number" name="personas" id="personas" class="form-control" min="1" value="<?= $row['personas'] ?>" required onchange="mostrarNinos()">
    </div>

    <div class="mb-3" id="campoLlevaNinos" style="display:<?= $row['ninos']>0?"block":"none" ?>;">
      <label>¿Lleva niños?</label>
      <select id="llevaNinos" class="form-select" onchange="mostrarCantidadNinos()">
        <option value="No" <?= $row['ninos']==0?"selected":"" ?>>No</option>
        <option value="Sí" <?= $row['ninos']>0?"selected":"" ?>>Sí</option>
      </select>
    </div>

    <div class="mb-3" id="campoCantidadNinos" style="display:<?= $row['ninos']>0?"block":"none" ?>;">
      <label>Cantidad de niños:</label>
      <input type="number" name="ninos" id="ninos" class="form-control" min="1" value="<?= $row['ninos'] ?>">
    </div>

    <div class="mb-3">
      <label>Hotel:</label>
      <select name="hotel" id="hotel" class="form-select" required></select>
    </div>

    <div class="mb-3">
      <label>Tour:</label>
      <select name="tour" id="tour" class="form-select" required></select>
    </div>

    <div class="mb-3">
      <label>Días de estancia:</label>
      <input type="number" name="dias" class="form-control" min="1" value="<?= $row['dias'] ?>" required>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label>Fecha de ingreso:</label>
        <input type="date" name="fecha_ingreso" class="form-control" value="<?= $row['fecha_ingreso'] ?>" required>
      </div>
      <div class="col-md-6">
        <label>Fecha de salida:</label>
        <input type="date" name="fecha_salida" class="form-control" value="<?= $row['fecha_salida'] ?>" required>
      </div>
    </div>

    <div class="mb-3">
      <label>Tipo de viaje:</label>
      <select name="tipo_viaje" class="form-select" required>
        <option value="Sencillo" <?= $row['tipo_viaje']=="Sencillo"?"selected":"" ?>>Sencillo (Solo ida)</option>
        <option value="Redondo" <?= $row['tipo_viaje']=="Redondo"?"selected":"" ?>>Redondo (Ida y vuelta)</option>
      </select>
    </div>

    <button type="submit" class="btn btn-success w-100">Guardar Cambios</button>
    <a href="registros.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
  </form>
</div>

<script>
const opciones = {
  "Cancún": { hoteles:["Grand Oasis","Hyatt Ziva","Iberostar"], tours:["Chichén Itzá","Isla Mujeres","Xcaret"] },
  "Ciudad de México": { hoteles:["Hilton Reforma","Marriott","Barceló"], tours:["Teotihuacán","Xochimilco","Chapultepec"] },
  "París": { hoteles:["Ritz","Pullman","Le Meurice"], tours:["Louvre","Torre Eiffel","Sena"] },
  "Tokio": { hoteles:["Park Hyatt","Granbell","APA Hotel"], tours:["Monte Fuji","Akihabara","Asakusa"] },
  "New York": { hoteles:["The Plaza","Marriott Marquis","Hilton Times"], tours:["Central Park","Empire State","Broadway"] },
  "Roma": { hoteles:["Hotel Eden","Hassler Roma","Rome Cavalieri"], tours:["Coliseo","Vaticano","Fontana di Trevi"] },
  "Londres": { hoteles:["The Savoy","The Langham","Corinthia"], tours:["Buckingham Palace","London Eye","British Museum"] },
  "Tulum": { hoteles:["Azulik","La Zebra","Nomade Tulum"], tours:["Ruinas de Tulum","Cenotes","Sian Ka'an"] },
  "San Francisco": { hoteles:["Fairmont","Hotel Nikko","The Ritz-Carlton"], tours:["Golden Gate","Alcatraz","Fisherman's Wharf"] },
  "Barcelona": { hoteles:["W Barcelona","Hotel Arts","Majestic Hotel"], tours:["Sagrada Familia","Parque Güell","La Rambla"] }
};

function actualizarOpciones() {
  const destino = document.getElementById("destino").value;
  const hotelSel = document.getElementById("hotel");
  const tourSel = document.getElementById("tour");
  hotelSel.innerHTML = ""; tourSel.innerHTML = "";

  if (destino && opciones[destino]) {
    opciones[destino].hoteles.forEach(h => {
      let opt = document.createElement("option");
      opt.value=h; opt.textContent=h;
      if(h=="<?= $row['hotel'] ?>") opt.selected=true;
      hotelSel.appendChild(opt);
    });
    opciones[destino].tours.forEach(t => {
      let opt = document.createElement("option");
      opt.value=t; opt.textContent=t;
      if(t=="<?= $row['tour'] ?>") opt.selected=true;
      tourSel.appendChild(opt);
    });
  }
}

// Inicializar selección al cargar
document.addEventListener("DOMContentLoaded", actualizarOpciones);

function mostrarNinos() {
  const personas = document.getElementById("personas").value;
  document.getElementById("campoLlevaNinos").style.display = personas > 1 ? "block" : "none";
}

function mostrarCantidadNinos() {
  const lleva = document.getElementById("llevaNinos").value;
  document.getElementById("campoCantidadNinos").style.display = lleva==="Sí" ? "block" : "none";
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
