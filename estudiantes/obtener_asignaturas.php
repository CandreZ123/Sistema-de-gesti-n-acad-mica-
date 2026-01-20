<?php
include '../admin/conexion.php';

if (isset($_POST['idDocente']) && isset($_POST['idGrupo'])) {
    $idDocente = mysqli_real_escape_string($conexion, $_POST['idDocente']);
    $idGrupo = mysqli_real_escape_string($conexion, $_POST['idGrupo']);
    
    // Consulta para obtener asignaturas que el docente imparte al grupo
    $query = "SELECT DISTINCT a.idAsignatura, a.NombreAsignatura 
              FROM asignaturas a
              INNER JOIN asignaciones asig ON a.idAsignatura = asig.idAsignatura
              WHERE asig.idDocente = '$idDocente' AND asig.idGrupo = '$idGrupo'";
    
    $result = mysqli_query($conexion, $query);

    if (mysqli_num_rows($result) > 0) {
        echo "<option value=''>Seleccione una asignatura</option>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $row['idAsignatura'] . "'>" . $row['NombreAsignatura'] . "</option>";
        }
    } else {
        echo "<option value=''>No hay asignaturas disponibles</option>";
    }
}
?>
