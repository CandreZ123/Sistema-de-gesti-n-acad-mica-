<?php
include('../conexion.php');

$id = intval($_POST['id']);

$query = "SELECT * FROM inscripciones_asignaturas WHERE idInscripcion = $id";
$resultado = mysqli_query($conexion, $query);

if ($fila = mysqli_fetch_assoc($resultado)) {
    echo json_encode([
        'idCarrera' => $fila['idCarrera'],           // datos.idCarrera
        'idGrupo' => $fila['idGrupo'],               // datos.idGrupo (nuevo campo)
        'idAsignatura' => $fila['idAsignatura'],     // datos.idAsignatura
        'idEstudiante' => $fila['idEstudiante'],     // datos.idEstudiante
        'fechaInscripcion' => $fila['fechaInscripcion'], // datos.fechaInscripcion
        'observaciones' => $fila['observaciones']    // datos.observaciones
    ]);
} else {
    echo json_encode([]);
}
?>
