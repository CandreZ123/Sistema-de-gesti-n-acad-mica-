<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include '../admin/conexion.php';

header('Content-Type: application/json');

if (isset($_GET['grupo_id'])) {
    $grupo_id = intval($_GET['grupo_id']);

    $query = "SELECT 
                asignaturas.NombreAsignatura AS asignatura, 
                CONCAT(docentes.NombresDocente, ' ', docentes.ApellidosDocente) AS docente
              FROM asignaciones 
              INNER JOIN asignaturas ON asignaciones.idAsignatura = asignaturas.idAsignatura 
              INNER JOIN docentes ON asignaciones.idDocente = docentes.idDocente 
              WHERE asignaciones.idGrupo = $grupo_id";

    $resultado = mysqli_query($conexion, $query);

    $datos = [];

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $datos[] = [
                'asignatura' => $fila['asignatura'],
                'docente' => $fila['docente']
            ];
        }
    }

    echo json_encode($datos);
}
?>
