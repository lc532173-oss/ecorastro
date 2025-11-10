<?php
$res = @mysqli_query($conexion,"SELECT * FROM Sensores ORDER BY Id_sensor ASC");
?>
<h1>Sensores</h1>
<table class="table">
<tr><th>ID</th><th>Tipo</th><th>Ubicación</th><th>Proveedor</th><th>Fecha</th></tr>
<?php while($res && $row = mysqli_fetch_assoc($res)): ?>
<tr>
  <td><?php echo $row['Id_sensor']; ?></td>
  <td><?php echo htmlspecialchars($row['Tipo']); ?></td>
  <td><?php echo htmlspecialchars($row['Ubicacion']); ?></td>
  <td><?php echo htmlspecialchars($row['Proveedor']); ?></td>
  <td><?php echo $row['Fecha_instalacion']; ?></td>
</tr>
<?php endwhile; ?>
</table>
