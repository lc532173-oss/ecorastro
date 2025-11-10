<?php
$k_sens = 0; $k_lect = 0; $k_conse = 0; $k_event = 0;
if($res=@mysqli_query($conexion,"SELECT COUNT(*) c FROM Sensores")) $k_sens=mysqli_fetch_assoc($res)['c'];
if($res=@mysqli_query($conexion,"SELECT COUNT(*) c FROM Lecturas")) $k_lect=mysqli_fetch_assoc($res)['c'];
if($res=@mysqli_query($conexion,"SELECT COUNT(*) c FROM Consejos")) $k_conse=mysqli_fetch_assoc($res)['c'];
if($res=@mysqli_query($conexion,"SELECT COUNT(*) c FROM Eventos")) $k_event=mysqli_fetch_assoc($res)['c'];
?>
<h1>Dashboard</h1>
<div class="grid">
  <div class="card"><h3>Sensores</h3><p><?= $k_sens ?></p></div>
  <div class="card"><h3>Lecturas</h3><p><?= $k_lect ?></p></div>
  <div class="card"><h3>Consejos</h3><p><?= $k_conse ?></p></div>
  <div class="card"><h3>Eventos</h3><p><?= $k_event ?></p></div>
</div>
