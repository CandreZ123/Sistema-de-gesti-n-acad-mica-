<?php
include('conexion.php');

header('Content-Type: application/json');

if(isset($_POST['idGrupo'])) {
    $idGrupo = (int)$_POST['idGrupo'];
    
    $query = "SELECT idEstudiante, CONCAT(NombresEstudiante, ' ', ApellidosEstudiante) AS NombreCompleto 
              FROM estudiantes 
              WHERE idGrupo = $idGrupo
              ORDER BY ApellidosEstudiante, NombresEstudiante";
    
    $result = mysqli_query($conexion, $query);
    
    $estudiantes = array();
    while($row = mysqli_fetch_assoc($result)) {
        $estudiantes[] = $row;
    }
    
    echo json_encode($estudiantes);
} else {
    echo json_encode(array());
}
?>