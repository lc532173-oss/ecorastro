<?php
if($_SERVER['REQUEST_METHOD']==='POST'){
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $correo = $_POST['correo'];
    $direccion = $_POST['direccion'];
    $edad = $_POST['edad'];
    $tel = $_POST['tel'];
    $pass = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conexion,"INSERT INTO Usuarios(Nombre,Apellido,Correo,Direccion,Edad,Contrasenia,Tel) VALUES (?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt,"ssssiss",$nombre,$apellido,$correo,$direccion,$edad,$pass,$tel);
    if(mysqli_stmt_execute($stmt)){
        echo "<div class='card success'>Usuario registrado correctamente</div>";
    } else {
        echo "<div class='card error'>Error al registrar</div>";
    }
}
?>
<h1>Registro de Usuarios</h1>
<div class="card" style="text-align:left;">
<form method="post" class="form">
  <input type="text" name="nombre" placeholder="Nombre" required>
  <input type="text" name="apellido" placeholder="Apellido" required>
  <input type="email" name="correo" placeholder="Correo" required>
  <input type="text" name="direccion" placeholder="Dirección" required>
  <input type="number" name="edad" placeholder="Edad" required>
  <input type="tel" name="tel" placeholder="Teléfono" required>
  <input type="password" name="contrasena" placeholder="Contraseña" required>
  <button class="btn">Registrar</button>
</form>
</div>
