<?php
include('conexion.php');

if(isset($_POST['idGrupo'])) {
    $idGrupo = $_POST['idGrupo'];
    
    $query = "SELECT idAsignatura, NombreAsignatura 
              FROM asignaturas 
              WHERE idGrupo = ? 
              ORDER BY NombreAsignatura";
    
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $idGrupo);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $asignaturas = array();
    while($row = $result->fetch_assoc()) {
        $asignaturas[] = $row;
    }
    
    echo json_encode($asignaturas);
}
?>