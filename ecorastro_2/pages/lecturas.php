<?php
$res = @mysqli_query($conexion,"SELECT * FROM Lecturas ORDER BY Fecha_hora DESC LIMIT 50");
?>
<h1>Últimas Lecturas</h1>
<table class="table">
<tr><th>ID</th><th>Sensor</th><th>Fecha/Hora</th><th>PM2.5</th><th>PM10</th><th>CO2</th><th>Temp</th><th>Humedad</th><th>ICA</th></tr>
<?php while($res && $row = mysqli_fetch_assoc($res)): ?>
<tr>
  <td><?php echo $row['Id_lectura']; ?></td>
  <td><?php echo $row['Id_sensor']; ?></td>
  <td><?php echo $row['Fecha_hora']; ?></td>
  <td><?php echo $row['PM25']; ?></td>
  <td><?php echo $row['PM10']; ?></td>
  <td><?php echo $row['CO2']; ?></td>
  <td><?php echo $row['Temperatura']; ?></td>
  <td><?php echo $row['Humedad']; ?></td>
  <td><?php echo $row['ICA']; ?></td>
</tr>
<?php endwhile; ?>
</table>
