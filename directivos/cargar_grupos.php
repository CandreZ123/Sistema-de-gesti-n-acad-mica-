<?php
session_start();
include '../admin/conexion.php';

if (isset($_SESSION['NombreUsuario']) && $_SESSION["NivelUsuario"] == 4) {
    if (isset($_GET['carrera_id'])) {
        $carreraId = $conexion->real_escape_string($_GET['carrera_id']);
        
        // 1. Obtenemos el nombre del grado (carrera)
        $carreraQuery = $conexion->query("
            SELECT NombreCarrera 
            FROM carreras 
            WHERE idCarrera = '$carreraId'
        ");
        $carreraNombre = $carreraQuery->fetch_assoc()['NombreCarrera'];
        
        // 2. Filtramos grupos que comienzan con el nombre del grado
        $query = $conexion->query("
            SELECT idGrupo, NombreGrupo 
            FROM grupos 
            WHERE NombreGrupo LIKE '".$conexion->real_escape_string($carreraNombre)."%'
            ORDER BY NombreGrupo
        ");
        
        $grupos = [];
        while ($row = $query->fetch_assoc()) {
            $grupos[] = $row;
        }
        
        header('Content-Type: application/json');
        echo json_encode($grupos);
    }
}
?>