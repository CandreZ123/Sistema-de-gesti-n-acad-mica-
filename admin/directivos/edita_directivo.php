<?php
include('../conexion.php');
$id = $_POST['id'];
$valores = mysqli_query($conexion,"SELECT * FROM directivos WHERE idDirectivo = '$id'");
$valores2 = mysqli_fetch_array($valores);
$datos = array(
				 
				0 => $valores2['NombresDirectivo'], 
			    1 => $valores2['ApellidosDirectivo'], 
				2 => $valores2['CedulaDirectivo'], 
				3 => $valores2['CorreoDirectivo'], 
				4 => $valores2['CelularDirectivo'], 
			    5 => $valores2['TelefonoDirectivo'], 
				6 => $valores2['DireccionDirectivo'],
				7 => $valores2['Estado'],
				); 
echo json_encode($datos);
?>