<?php
include('../../admin/conexion.php');
session_start();
$codigo = $_SESSION["Codigo"];
$dato   = $conexion->real_escape_string($_POST['dato']);

$sql = "
  SELECT 
    ie.id,
    ie.observaciones  AS Observaciones,
    est.CarnetEstudiante AS carnet,
    CONCAT(est.NombresEstudiante,' ', est.ApellidosEstudiante) AS Estudiante,
    asg.NombreAsignatura AS Asignatura,
    ie.periodo       AS Periodo,
    ie.puntaje       AS Puntaje,
    ie.fecha_inicio  AS FechaInicio,
    ie.fecha_fin     AS FechaFin
  FROM informe_evaluativo ie
  JOIN estudiantes est ON ie.estudiante_id = est.idEstudiante
  JOIN asignaturas asg ON ie.asignatura_id = asg.idAsignatura
  WHERE ie.idDocente = $codigo
    AND est.CarnetEstudiante LIKE '%$dato%'
  ORDER BY ie.id ASC
";

$registro = mysqli_query($conexion, $sql);


echo '<table class="table table-striped table-hover">';
echo '<tr>
        <th>Observaciones</th>
    <!--<th>Carnet</th> -->
        <th>Estudiante</th>
        <th>Asignatura</th>
        <th>Periodo</th>
        <th>Puntaje</th>
        <th>Fecha Inicio</th>
        <th>Fecha Fin</th>
        <th>Opciones</th>
      </tr>';

if (mysqli_num_rows($registro)) {
  while ($r = mysqli_fetch_assoc($registro)) {
    echo '<tr>
      <td>'.$r['Observaciones'].'</td>
 <!-- <td>'.$r['carnet'].'</td> -->
      <td>'.$r['Estudiante'].'</td>
      <td>'.$r['Asignatura'].'</td>
      <td>'.$r['Periodo'].'</td>
      <td>'.$r['Puntaje'].'</td>
      <td>'.$r['FechaInicio'].'</td>
      <td>'.$r['FechaFin'].'</td>
      <td>
         <a href="/proyecto SIAD/docentes/informe_estudiantes/edita_evaluacionE.php?id=' . $r['id'] . '" title="Editar">
            <img src="/Proyecto SIAD/docentes/images/lapiz.png" width="25px" height="25px">
         </a>
        <a href="javascript:eliminarRegistro('.$r['id'].');">
            <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" />
        </a> 
      </td>
    </tr>';
  }
} else {
  echo '<tr><td colspan="9">No se encontraron resultados</td></tr>';
}
echo '</table>';
