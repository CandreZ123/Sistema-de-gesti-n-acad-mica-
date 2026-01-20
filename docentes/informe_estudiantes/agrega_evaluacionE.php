
<?php
include('../../admin/conexion.php');
session_start();
$codigo = $_SESSION["Codigo"];

$id = $_POST['id-registro'];
$proceso = $_POST['pro'];
$observaciones = $_POST['observaciones'];
$estudiante = $_POST['estudiante'];
$asignatura = $_POST['asignatura'];
$periodo = $_POST['periodo'];
$puntaje = $_POST['puntaje'];
$fecha_inicio = $_POST['fecha_inicio'];
$fecha_fin = $_POST['fecha_fin'];

switch($proceso){
    case 'Registro':
        mysqli_query($conexion, "INSERT INTO informe_evaluativo (observaciones, estudiante_id, asignatura_id, periodo, puntaje, idDocente, fecha_inicio, fecha_fin) 
        VALUES ('$observaciones', '$estudiante', '$asignatura', '$periodo', '$puntaje', '$codigo', '$fecha_inicio', '$fecha_fin')");
        break;

    case 'Edicion':
        mysqli_query($conexion, "UPDATE informe_evaluativo SET 
            observaciones = '$observaciones',
            estudiante_id = '$estudiante',
            asignatura_id = '$asignatura',
            periodo = '$periodo',
            puntaje = '$puntaje',
            fecha_inicio = '$fecha_inicio',
            fecha_fin = '$fecha_fin'
        WHERE id = '$id'");
        break;
}

$registro = mysqli_query($conexion, "SELECT 
    ie.id as id,
    ie.observaciones as Observaciones,
    est.CarnetEstudiante as carnet,
    CONCAT(est.NombresEstudiante,' ', est.ApellidosEstudiante) as Estudiante,
    asg.NombreAsignatura as Asignatura,
    ie.periodo as Periodo,
    ie.puntaje as Puntaje,
    ie.fecha_inicio as FechaInicio,
    ie.fecha_fin as FechaFin,
    CONCAT(doc.NombresDocente,' ', doc.ApellidosDocente) as Docente
FROM informe_evaluativo ie
INNER JOIN docentes doc ON doc.idDocente = ie.idDocente
INNER JOIN estudiantes est ON ie.estudiante_id = est.idEstudiante
INNER JOIN asignaturas asg ON ie.asignatura_id = asg.idAsignatura
WHERE doc.idDocente = '$codigo' ORDER BY ie.id ASC");

echo '<table class="table table-striped table-condensed table-hover">
    <tr>    
        <th width="15%">Observaciones</th>
    <!--<th width="10%">Carnet</th> -->
        <th width="15%">Estudiante</th>
        <th width="15%">Asignatura</th>
        <th width="10%">Periodo</th>
        <th width="10%">Puntaje</th>
        <th width="10%">Fecha Inicio</th>
        <th width="10%">Fecha Fin</th>                  
        <th width="10%">Opciones</th>
    </tr>';

while($registro2 = mysqli_fetch_array($registro)){
    echo '<tr>
        <td>'.$registro2['Observaciones'].'</td>
   <!-- <td>'.$registro2['carnet'].'</td> -->
        <td>'.$registro2['Estudiante'].'</td>
        <td>'.$registro2['Asignatura'].'</td>
        <td>'.$registro2['Periodo'].'</td>
        <td>'.$registro2['Puntaje'].'</td>
        <td>'.$registro2['FechaInicio'].'</td>
        <td>'.$registro2['FechaFin'].'</td>
        <td>
            <a href="javascript:editarRegistro('.$registro2['id'].');">
                <img src="images/lapiz.png" width="25" height="25" alt="delete" title="Editar" /></a>
            <a href="javascript:eliminarRegistro('.$registro2['id'].');">
                <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" /></a>                                        
        </td>
    </tr>';
}
echo '</table>';
?>
