<?php
include('../conexion.php');  // Asegúrate de que conexion.php usa mysqli_connect()

$dato = $_POST['dato'];

// Usamos mysqli_query en lugar de mysql_query
$registro = mysqli_query($conexion, "SELECT asignaciones.idAsignacion AS id, asignaciones.Descripcion AS Asignacion, 
            CONCAT(docentes.NombresDocente,' ',docentes.ApellidosDocente) AS Docente, 
            asignaturas.NombreAsignatura AS Asignatura, grupos.NumeroGrupo AS Grupo, 
            turnos.NombreTurno AS Turno, horarios.NombreHorario AS Horario, 
            asignaciones.Estado AS Estado, asignaciones.NumeroAsignacion AS NumeroA,
            asignaciones.dia AS Dia
FROM asignaciones 
INNER JOIN docentes ON asignaciones.idDocente = docentes.idDocente 
INNER JOIN asignaturas ON asignaciones.idAsignatura = asignaturas.idAsignatura 
INNER JOIN grupos ON asignaciones.idGrupo = grupos.idGrupo 
INNER JOIN turnos ON asignaciones.idTurno = turnos.idTurno 
INNER JOIN horarios ON asignaciones.idHorario = horarios.idHorario
WHERE asignaciones.Descripcion LIKE '%$dato%' 
ORDER BY asignaciones.idAsignacion ASC");

if (!$registro) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

echo '<table class="table table-striped table-condensed table-hover table-responsive">
        <tr>
            <th width="10%">Descripcion</th>  
            <th width="15%">Docente</th> 
            <th width="15%">Asignatura</th>
            <th width="7%">Grupo</th>
            <th width="8%">Turno</th>        
            <th width="10%">Horario</th>
            <th width="8%">Día</th>
            <th width="10%">Estado</th>
            <th width="10%">Numero</th>
            <th width="10%">Opciones</th>
        </tr>';

if (mysqli_num_rows($registro) > 0) {
    while ($registro2 = mysqli_fetch_array($registro)) {
        echo '<tr>
                  <td>' . htmlspecialchars($registro2['Asignacion']) . '</td>
                  <td>' . htmlspecialchars($registro2['Docente']) . '</td>
                  <td>' . htmlspecialchars($registro2['Asignatura']) . '</td>
                  <td>' . htmlspecialchars($registro2['Grupo']) . '</td>
                  <td>' . htmlspecialchars($registro2['Turno']) . '</td>
                  <td>' . htmlspecialchars($registro2['Horario']) . '</td>
                  <td>' . htmlspecialchars($registro2['Dia']) . '</td>
                  <td>' . htmlspecialchars($registro2['Estado']) . '</td>
                  <td>' . htmlspecialchars($registro2['NumeroA']) . '</td>
                  <td>
                      <a href="javascript:editarRegistro(' . $registro2['id'] . ');">
                          <img src="images/lapiz.png" width="25" height="25" alt="edit" title="Editar" />
                      </a>
                      <a href="javascript:eliminarRegistro(' . $registro2['id'] . ');">
                          <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" />
                      </a>
                  </td>
              </tr>';
    }
} else {
    echo '<tr>
            <td colspan="11">No se encontraron resultados</td>
          </tr>';
}

echo '</table>';

// Cerramos la conexión
mysqli_close($conexion);
?>