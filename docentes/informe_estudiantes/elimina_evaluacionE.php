<?php
include('../../admin/conexion.php');
session_start();
$codigo = $_SESSION["Codigo"];
$id = $_POST['id'];

// Eliminar el informe evaluativo
mysqli_query($conexion, "DELETE FROM informe_evaluativo WHERE id = '$id'");

// Consultar nuevamente los informes evaluativos para mostrar el listado actualizado
$registro = mysqli_query($conexion, "
SELECT 
    ie.id AS id,
    ie.observaciones AS Observaciones,
    est.CarnetEstudiante AS carnet,
    CONCAT(est.NombresEstudiante, ' ', est.ApellidosEstudiante) AS Estudiante,
    asg.NombreAsignatura AS Asignatura,
    ie.periodo AS Periodo,
    ie.puntaje AS Puntaje,
    ie.fecha_inicio AS FechaInicio,
    ie.fecha_fin AS FechaFin,
    CONCAT(doc.NombresDocente, ' ', doc.ApellidosDocente) AS Docente
FROM informe_evaluativo ie
INNER JOIN docentes doc ON doc.idDocente = ie.idDocente
INNER JOIN estudiantes est ON ie.estudiante_id = est.idEstudiante
INNER JOIN asignaturas asg ON ie.asignatura_id = asg.idAsignatura
WHERE doc.idDocente = '$codigo'
ORDER BY ie.id ASC
");

// Mostrar la tabla
echo '<table class="table table-striped table-condensed table-hover table-responsive">
    <tr>
        <th width="10%">Observaciones</th>
        <th width="10%">Carnet</th>
        <th width="15%">Estudiante</th>
        <th width="15%">Asignatura</th>
        <th width="10%">Periodo</th>
        <th width="10%">Puntaje</th>
        <th width="10%">Fecha Inicio</th>
        <th width="10%">Fecha Fin</th>
        <th width="10%">Opciones</th>
    </tr>';

while ($registro2 = mysqli_fetch_array($registro)) {
    echo '<tr>
        <td>' . $registro2['Observaciones'] . '</td>
        <td>' . $registro2['carnet'] . '</td>
        <td>' . $registro2['Estudiante'] . '</td>
        <td>' . $registro2['Asignatura'] . '</td>
        <td>' . $registro2['Periodo'] . '</td>
        <td>' . $registro2['Puntaje'] . '</td>
        <td>' . $registro2['FechaInicio'] . '</td>
        <td>' . $registro2['FechaFin'] . '</td>
        <td>
            <a href="/proyecto SIAD/docentes/informe_estudiantes/edita_evaluacionE.php?id=' . $registro2['id'] . '" title="Editar">
            <img src="/Proyecto SIAD/docentes/images/lapiz.png" width="25px" height="25px">
         </a>
        <a href="javascript:eliminarRegistro('.$registro2['id'].');">
            <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" />
        </a> 
        </td>
    </tr>';
}

echo '</table>';
?>
