<?php
include('../conexion.php');

$id = $_POST['id-registro'];
$proceso = $_POST['pro'];
$nombre = $_POST['nombre'];
$docente = $_POST['docente'];
$asignatura = $_POST['asignatura'];
$grupo = $_POST['grupo'];
$dia = $_POST['dia'];
$turno = $_POST['turno'];
$horario = $_POST['horario'];
$estado = $_POST['estado'];
$numero = $_POST['numero'];

switch ($proceso) {
    case 'Registro':
        $query = "INSERT INTO asignaciones (Descripcion, idDocente, idAsignatura, idGrupo, idTurno, idHorario, Estado, NumeroAsignacion, dia) 
                  VALUES ('$nombre', '$docente', '$asignatura', '$grupo', '$turno', '$horario', '$estado', '$numero', '$dia')";
        mysqli_query($conexion, $query) or die("Error en Registro: " . mysqli_error($conexion));
        break;
    
    case 'Edicion':
        $query = "UPDATE asignaciones SET Descripcion = '$nombre', idAsignatura = '$asignatura', idGrupo = '$grupo', idTurno = '$turno', idHorario = '$horario', Estado = '$estado', NumeroAsignacion = '$numero', dia = '$dia' 
                  WHERE idAsignacion = '$id'";
        mysqli_query($conexion, $query) or die("Error en Edición: " . mysqli_error($conexion));
        break;
}

$query = "SELECT asignaciones.idAsignacion AS id, asignaciones.Descripcion AS Asignacion, 
                 CONCAT(docentes.NombresDocente, ' ', docentes.ApellidosDocente) AS Docente, 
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
          ORDER BY asignaciones.idAsignacion ASC";

$registro = mysqli_query($conexion, $query) or die("Error en consulta: " . mysqli_error($conexion));

echo '<table class="table table-striped table-condensed table-hover">';
echo '<tr>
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
                <a href="javascript:editarRegistro('.$registro2['id'].');">
                  <img src="images/lapiz.png" width="25" height="25" alt="delete" title="Editar" />
                </a>
                <a href="javascript:eliminarRegistro('.$registro2['id'].');">
                  <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" />
                </a>
            </td>
          </tr>';
}

echo '</table>';
?>