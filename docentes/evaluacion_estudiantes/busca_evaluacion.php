<?php
include('../../admin/conexion.php');
session_start();
$codigo = $_SESSION["Codigo"];
$dato = $_POST['dato'];

$registro = mysqli_query($conexion,"SELECT evaluaciones.id as id, evaluaciones.observaciones as Evaluacion, estudiantes.CarnetEstudiante as carnet, concat (estudiantes.NombresEstudiante,' ', estudiantes.ApellidosEstudiante) as Estudiante,  asignaturas.NombreAsignatura as Asignatura,  
evaluaciones.Unidad as Unidad,  evaluaciones.Tarea as Tarea,  concat (docentes.NombresDocente,' ',docentes.ApellidosDocente) as Docente,  evaluaciones.Puntaje as Puntaje, evaluaciones.FechaEvaluacion as Fecha
FROM docentes INNER JOIN evaluaciones ON  docentes.idDocente =  evaluaciones.idDocente 
              INNER JOIN estudiantes ON  evaluaciones.estudiante_id =  estudiantes.idEstudiante 
        INNER JOIN grupos ON  estudiantes.IdGrupo =  grupos.idGrupo 
        INNER JOIN asignaturas ON  evaluaciones.asignatura_id =  asignaturas.idAsignatura
where  docentes.idDocente = '$codigo' and estudiantes.CarnetEstudiante LIKE '%$dato%' ORDER BY evaluaciones.id ASC");

       echo '<table class="table table-striped table-condensed table-hover table-responsive">
        	<tr>
                        
                        <th width="10%">Evaluacion</th> 
                        <th width="10%">Carnet</th>
                        <th width="15%">Estudiante</th>
                        <th width="15%">Asignatura</th> 
                        <th width="10%">Unidad</th> 
                        <th width="10%">Tarea</th>  
                        <th width="10%">Puntaje</th>
                        <th width="10%">Fecha</th>                  
                        <th width="10%">Opciones</th>
            </tr>';
      if(mysqli_num_rows($registro)>0){
	     while($registro2 = mysqli_fetch_array($registro)){
		      echo '<tr>
                          
                          <td>'.$registro2['Evaluacion'].'</td>
                          <td>'.$registro2['carnet'].'</td>
                          <td>'.$registro2['Estudiante'].'</td>
                          <td>'.$registro2['Asignatura'].'</td>
                          <td>'.$registro2['Unidad'].'</td> 
                          <td>'.$registro2['Tarea'].'</td>
                          <td>'.$registro2['Puntaje'].'</td>
                          <td>'.$registro2['Fecha'].'</td>               
                          <td>
                              <a href="evaluacion_estudiantes/edita_evaluacion.php?id=' . $registro2['id'] . '" title="Editar">
                                    <img src="/Proyecto SIAD/docentes/images/lapiz.png" width="25px" height="25px">
                              </a>
                              <a href="javascript:eliminarRegistro('.$registro2['id'].');">
                                    <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" />
                              </a>                                        
                          </td>
                       </tr>';
      	}
      }else{
      	echo '<tr>
      				<td colspan="10">No se encontraron resultados</td>
      			</tr>';
      }
      echo '</table>';
?>
