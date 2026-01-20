<?php
include 'conexion.php';

header('Content-Type: application/json');

if(isset($_POST['idGrupo'])) {
    $idGrupo = (int)$_POST['idGrupo'];
    
    $query = "SELECT idAsignatura, NombreAsignatura 
              FROM asignaturas 
              WHERE IdGrupo = $idGrupo
              ORDER BY NombreAsignatura";
    
    $result = mysqli_query($conexion, $query);
    
    $asignaturas = array();
    while($row = mysqli_fetch_assoc($result)) {
        $asignaturas[] = $row;
    }
    
    echo json_encode($asignaturas);
} else {
    echo json_encode(array());
}
?>