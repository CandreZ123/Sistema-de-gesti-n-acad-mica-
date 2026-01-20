<?php
include $_SERVER['DOCUMENT_ROOT'].'/Proyecto SIAD/admin/conexion.php';

if(isset($_POST['grupo_id'])) {
    $grupoId = $_POST['grupo_id'];
    
    // Depuración: Verifica el valor recibido
    error_log("Datos recibidos - grupo_id: $grupoId");
    
    $query = "SELECT idEstudiante, CONCAT(NombresEstudiante, ' ', ApellidosEstudiante) AS nombreCompleto 
              FROM estudiantes 
              WHERE IdGrupo = ? AND Estado = 1";
    
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $grupoId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $options = '<option value="">Seleccione un estudiante</option>';
    
    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $options .= '<option value="'.$row['idEstudiante'].'">'.$row['nombreCompleto'].'</option>';
        }
    } else {
        $options .= '<option value="">No hay estudiantes en este grupo</option>';
        error_log("No se encontraron estudiantes para grupo: $grupoId");
    }
    
    echo $options;
} else {
    echo '<option value="">Error: Datos incompletos</option>';
    error_log("Datos incompletos recibidos en get_estudiantes.php");
}
?>