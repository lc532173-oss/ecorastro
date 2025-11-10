<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $fecha = $_POST['Fecha'];
  $hora = $_POST['Hora_in'];
  $lugar = $_POST['Lugar'];
  $desc = $_POST['Descripcion'];
  if($fecha && $hora && $lugar && $desc){
    mysqli_query($conexion,"INSERT INTO Eventos (Id_usuario,Hora_in,Fecha,Descripcion,Lugar)
      VALUES (NULL,'$hora','$fecha','$desc','$lugar')");
  }
}
$res = @mysqli_query($conexion,"SELECT * FROM Eventos ORDER BY Fecha DESC");
?>
<h1>Eventos Comunitarios</h1>
<div class="card" style="margin-bottom:20px; text-align:left;">
  <h3 style="color:#26a69a;">Crear Nuevo Evento</h3>
  <form method="post" class="form">
    <input type="date" name="Fecha" required>
    <input type="time" name="Hora_in" required>
    <input type="text" name="Lugar" placeholder="Lugar" required>
    <textarea name="Descripcion" placeholder="Descripción del evento" required></textarea>
    <button class="btn">Guardar</button>
  </form>
</div>
<div class="grid">
<?php while($res && $row = mysqli_fetch_assoc($res)): ?>
  <div class="card" style="text-align:left;">
    <h3 style="color:#26a69a;"><?php echo htmlspecialchars($row['Descripcion']); ?></h3>
    <p><strong>Fecha:</strong> <?php echo $row['Fecha']; ?><br>
       <strong>Hora:</strong> <?php echo $row['Hora_in']; ?><br>
       <strong>Lugar:</strong> <?php echo htmlspecialchars($row['Lugar']); ?></p>
  </div>
<?php endwhile; ?>
</div>
