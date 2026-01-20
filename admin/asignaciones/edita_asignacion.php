<?php
include('../conexion.php');
$id = $_POST['id'];
$valores = mysqli_query($conexion, "SELECT * FROM asignaciones WHERE idAsignacion = '$id'");

if (!$valores) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

$valores2 = mysqli_fetch_array($valores);

$datos = array(
    0 => $valores2['Descripcion'], 
    1 => $valores2['idDocente'], 
    2 => $valores2['idAsignatura'], 
    3 => $valores2['idGrupo'], 
    4 => $valores2['idTurno'], 
    5 => $valores2['idHorario'],
    6 => $valores2['Estado'],
    7 => $valores2['NumeroAsignacion'],
    8 => $valores2['dia']  // Agregamos el campo dia
);

echo json_encode($datos);

// Cerrar conexión
mysqli_close($conexion);
?>