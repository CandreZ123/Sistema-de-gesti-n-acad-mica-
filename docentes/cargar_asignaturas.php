<?php
include '../admin/conexion.php';

if(isset($_POST['idGrupo']) && isset($_POST['idDocente'])) {
    $idGrupo = $_POST['idGrupo'];
    $idDocente = $_POST['idDocente'];
    
    $query = "SELECT a.idAsignatura, a.NombreAsignatura 
              FROM asignaciones asg
              INNER JOIN asignaturas a ON asg.idAsignatura = a.idAsignatura
              WHERE asg.idDocente = $idDocente 
              AND asg.idGrupo = $idGrupo
              AND asg.Estado = 1
              ORDER BY a.NombreAsignatura";
    
    $result = mysqli_query($conexion, $query);
    
    $options = '<option value="">--Seleccione una asignatura--</option>';
    while($row = mysqli_fetch_assoc($result)) {
        $options .= '<option value="'.$row['idAsignatura'].'">'.$row['NombreAsignatura'].'</option>';
    }
    
    echo $options;
}
?>