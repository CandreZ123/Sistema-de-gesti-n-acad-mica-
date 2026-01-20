<?php
include $_SERVER['DOCUMENT_ROOT'].'/Proyecto SIAD/admin/conexion.php';

if(isset($_POST['grupo_id']) && isset($_POST['docente_id'])) {
    $grupoId = $_POST['grupo_id'];
    $docenteId = $_POST['docente_id'];
    
    // Depuración: Verifica los valores recibidos
    error_log("Datos recibidos - grupo_id: $grupoId, docente_id: $docenteId");
    
    $query = "SELECT a.idAsignatura, a.NombreAsignatura 
              FROM asignaciones asg
              INNER JOIN asignaturas a ON asg.idAsignatura = a.idAsignatura
              WHERE asg.idGrupo = ? AND asg.idDocente = ? AND asg.Estado = 1
              GROUP BY a.idAsignatura";
    
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("ii", $grupoId, $docenteId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $options = '<option value="">Seleccione una asignatura</option>';
    
    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $options .= '<option value="'.$row['idAsignatura'].'">'.$row['NombreAsignatura'].'</option>';
        }
    } else {
        $options .= '<option value="">No hay asignaturas para este grupo</option>';
        error_log("No se encontraron asignaturas para grupo: $grupoId y docente: $docenteId");
    }
    
    echo $options;
} else {
    echo '<option value="">Error: Datos incompletos</option>';
    error_log("Datos incompletos recibidos en get_asignaturas.php");
}
?>