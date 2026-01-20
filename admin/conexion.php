<?php
$conexion = mysqli_connect('localhost', 'root', '', 'siad');

// Verificar la conexión
if (!$conexion) {
    die("Error al conectar: " . mysqli_connect_error());
}
?>