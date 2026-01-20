<?php
include('../conexion.php');

$id = intval($_POST['id']);
$query = "SELECT * FROM asignaturas WHERE idAsignatura = $id";
$valores2 = mysqli_query($conexion, $query);

if ($fila = mysqli_fetch_assoc($valores2)) {
    echo json_encode([
        $fila['NombreAsignatura'], 
        $fila['IdCarrera'],  // CORREGIDO
        $fila['IdGrupo'], 
        $fila['IdCuatrimestre']  // CORREGIDO
    ]);
} else {
    echo json_encode([]);
}
?>
