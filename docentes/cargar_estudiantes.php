<?php
include '../admin/conexion.php';

if(isset($_POST['idAsignatura']) && isset($_POST['idGrupo'])) {
    $idAsignatura = $_POST['idAsignatura'];
    $idGrupo = $_POST['idGrupo'];
    
    $query = "SELECT e.idEstudiante, CONCAT(e.NombresEstudiante, ' ', e.ApellidosEstudiante) AS Estudiante
              FROM inscripciones_Asignaturas ia
              INNER JOIN estudiantes e ON ia.idEstudiante = e.idEstudiante
              WHERE ia.idAsignatura = $idAsignatura
              AND ia.idGrupo = $idGrupo
              ORDER BY Estudiante";
    
    $result = mysqli_query($conexion, $query);
    
    $options = '<option value="">--Seleccione un estudiante--</option>';
    while($row = mysqli_fetch_assoc($result)) {
        $options .= '<option value="'.$row['idEstudiante'].'">'.$row['Estudiante'].'</option>';
    }
    
    echo $options;
}
?>