<?php
include '../admin/conexion.php';
session_start();

if (isset($_POST['idDocente']) && isset($_POST['idAsignatura'])) {
    $idDocente = intval($_POST['idDocente']);
    $idAsignatura = intval($_POST['idAsignatura']);
    $codigoEstudiante = $_SESSION['Codigo'] ?? 0;

    $sql = "SELECT pt.idPlanificacion, pt.descripcionTarea, pt.FechaPresentacion
            FROM planificacion_tareas pt
            LEFT JOIN entrega_tareas et 
                ON pt.idPlanificacion = et.idPlanificacion 
                AND et.idEstudiante = $codigoEstudiante
            WHERE pt.idDocente = $idDocente
              AND pt.idAsignatura = $idAsignatura
              AND pt.FechaPresentacion >= NOW()
              AND et.idPlanificacion IS NULL
            ORDER BY pt.FechaPresentacion ASC";

    $result = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo '<option value="">Seleccione una tarea</option>';
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<option value="'.$row['idPlanificacion'].'">'.
                 htmlspecialchars($row['descripcionTarea']).' (Vence: '.$row['FechaPresentacion'].')'.
                 '</option>';
        }
    } else {
        echo '<option value="">🎉 Todas tus tareas están al día. No tienes tareas pendientes.</option>';
    }
} else {
    echo '<option value="">Datos incompletos</option>';
}
?>

