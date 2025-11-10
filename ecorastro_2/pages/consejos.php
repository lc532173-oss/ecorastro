<?php
$res = @mysqli_query($conexion,"SELECT * FROM Consejos ORDER BY Id_consejo DESC");
?>
<h1>Consejos Ambientales</h1>
<div class="grid">
<?php while($res && $row = mysqli_fetch_assoc($res)): ?>
  <div class="card" style="text-align:left;">
    <h3 style="color:#26a69a;"><?php echo htmlspecialchars($row['Titulo']); ?></h3>
    <p><?php echo htmlspecialchars($row['Descripcion']); ?></p>
  </div>
<?php endwhile; ?>
</div>
