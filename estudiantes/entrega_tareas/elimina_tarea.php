<?php
session_start(); // Necesario para usar $_SESSION

include('../../admin/conexion.php');

if (isset($_SESSION["Codigo"])) {
    $codigo = $_SESSION["Codigo"]; // Ahora sí definida correctamente
} else {
    // Si no existe la sesión, puedes redirigir o lanzar error
    die("Acceso no autorizado.");
}

$id = $_POST['id'];

// Elimina la tarea
mysqli_query($conexion, "DELETE FROM entrega_tareas WHERE idEntregaTareas = '$id'");

// Consulta para recargar la tabla después de eliminar
$registro = mysqli_query($conexion, "
SELECT 
    entrega_tareas.idEntregaTareas AS id,
    entrega_tareas.CodigoTareaDocente AS CodigoDocente,
    asignaturas.NombreAsignatura AS Asignatura,
    entrega_tareas.Descripcion AS Descripcion,
    entrega_tareas.CodigoEnvioTarea AS CodigoTarea,
    entrega_tareas.Archivo AS Archivo
FROM entrega_tareas 
INNER JOIN asignaturas ON entrega_tareas.idAsignatura = asignaturas.idAsignatura 
INNER JOIN estudiantes ON entrega_tareas.idEstudiante = estudiantes.idEstudiante
WHERE estudiantes.idEstudiante = '$codigo'
ORDER BY entrega_tareas.idEntregaTareas ASC
");

echo '<table class="table table-striped table-condensed table-hover table-responsive">
        	          <tr>
                      
                        <th width="15%">Asignatura</th>
                        <th width="20%">Descripcion Tarea</th>
                        <th width="15%">Codigo Tarea Enviada</th> 
                        <th width="20%">Archivo</th>                  
                        <th width="15%">Opciones</th>
                   </tr>';
	while($registro2 = mysqli_fetch_array($registro)){
		        echo '<tr>
		                     
                           
                          <td>'.$registro2['Asignatura'].'</td>
                          <td>'.$registro2['Descripcion'].'</td>
                          <td>'.$registro2['CodigoTarea'].'</td>
                          <td>'.$registro2['Archivo'].'</td>                 
                           <td> <a href="entrega_tareas/pdf/archivo.php?id='.$registro2['id'].'"> <img src="../docentes/images/verArchivo.png" width="25" height="25" alt="delete" title="Ver Archivo" /></a>
                              <a href="javascript:eliminarRegistro('.$registro2['id'].');">
                             <img src="../docentes/images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" /></a>                                        
                             </td>                                       
                             </td>
			         	</tr>';
	}
echo '</table>';
?>