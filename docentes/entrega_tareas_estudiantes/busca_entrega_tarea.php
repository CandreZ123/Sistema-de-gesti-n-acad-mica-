<?php
include('../../admin/conexion.php');
session_start();
$codigo = $_SESSION["Codigo"];
$dato = isset($_POST['asignatura']) ? trim($_POST['asignatura']) : '';


$where = "";
if (!empty($dato)) {
    $where = "AND (asignaturas.NombreAsignatura LIKE '%$dato%' OR estudiantes.NombresEstudiante LIKE '%$dato%')";
}

$registro = mysqli_query($conexion,"SELECT CONCAT(estudiantes.NombresEstudiante,' ',estudiantes.ApellidosEstudiante) AS Estudiante, 
asignaturas.NombreAsignatura AS Asignatura, 
entrega_tareas.Descripcion AS Descripcion, 
entrega_tareas.Archivo AS Archivo, 
entrega_tareas.fecha_entrega AS Fecha 
FROM asignaciones 
INNER JOIN asignaturas ON asignaciones.idAsignatura = asignaturas.idAsignatura 
INNER JOIN entrega_tareas ON asignaturas.idAsignatura = entrega_tareas.idAsignatura 
INNER JOIN estudiantes ON entrega_tareas.idEstudiante = estudiantes.idEstudiante 
WHERE asignaciones.idDocente = '$codigo' 
AND (asignaturas.NombreAsignatura LIKE '%$dato%' OR estudiantes.NombresEstudiante LIKE '%$dato%') 
GROUP BY estudiantes.idEstudiante");

echo '<table class="table table-striped table-condensed table-hover table-responsive">
        <tr> 
            <th width="20%">Estudiante</th> 
            <th width="15%">Asignatura</th>
            <th width="15%">Tarea M.</th>
            <th width="15%">Archivo</th> 
            <th width="15%">Fecha de Entrega</th>                  
        </tr>';

if(mysqli_num_rows($registro)>0){
    while($registro2 = mysqli_fetch_array($registro)){
        echo '<tr>
                <td>'.$registro2['Estudiante'].'</td>
                <td>'.$registro2['Asignatura'].'</td>
                <td>'.$registro2['Descripcion'].'</td>
                <td>'.$registro2['Archivo'].'</td>
                <td>'.$registro2['Fecha'].'</td>                 
            </tr>';
    }
} else {
    echo '<tr>
            <td colspan="10">No se encontraron resultados</td>
        </tr>';
}
echo '</table>';
?>
