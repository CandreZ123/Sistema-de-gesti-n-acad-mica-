<?php
include 'conexion.php';

header('Content-Type: application/json');

if(isset($_POST['idCarrera'])) {
    $idCarrera = (int)$_POST['idCarrera'];
    
    // Obtener el nombre de la carrera para buscar grupos relacionados
    $queryCarrera = mysqli_query($conexion, "SELECT NombreCarrera FROM carreras WHERE idCarrera = $idCarrera");
    $carrera = mysqli_fetch_assoc($queryCarrera);
    $nombreCarrera = $carrera['NombreCarrera'];
    
    // Buscar grupos que comiencen con el nombre de la carrera
    $query = "SELECT idGrupo, NombreGrupo 
              FROM grupos 
              WHERE NombreGrupo LIKE '".mysqli_real_escape_string($conexion, $nombreCarrera)."%'
              ORDER BY NombreGrupo";
    
    $result = mysqli_query($conexion, $query);
    
    $grupos = array();
    while($row = mysqli_fetch_assoc($result)) {
        $grupos[] = $row;
    }
    
    echo json_encode($grupos);
} else {
    echo json_encode(array());
}
?>