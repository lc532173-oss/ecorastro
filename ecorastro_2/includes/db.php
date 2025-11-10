<?php
// Conexión MySQL
$conexion = mysqli_connect("localhost","root","","ecorastro");
if(!$conexion){
    die("Error de conexión: " . mysqli_connect_error());
}
?>
