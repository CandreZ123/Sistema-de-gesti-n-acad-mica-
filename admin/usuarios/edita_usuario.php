<?php
include('../conexion.php');
$id = $_POST['id'];

$valores = mysqli_query($conexion, "SELECT * FROM usuarios WHERE idUsuario = '$id'");
$valores2 = mysqli_fetch_array($valores);

// 🚫 No enviamos la contraseña (queda en blanco en el formulario)
$datos = array(
    0 => $valores2['NombreUsuario'], 
    1 => "",  // Campo vacío, el admin puede escribir una nueva si quiere
    2 => $valores2['NivelUsuario'], 
    3 => $valores2['Codigo'], 
); 

echo json_encode($datos);
?>
