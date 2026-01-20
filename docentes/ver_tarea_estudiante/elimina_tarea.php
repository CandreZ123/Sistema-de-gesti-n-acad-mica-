<?php
include('../../admin/conexion.php');

session_start();
$codigo = $_SESSION["Codigo"];

$id = $_POST['id'];

// Obtener la ruta del archivo antes de eliminar el registro
$stmt = $conexion->prepare("SELECT archivo FROM entrega_tareas WHERE idEntregaTareas = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($archivo);
$stmt->fetch();
$stmt->close();

// Eliminar el archivo si existe en el servidor
if (!empty($archivo) && file_exists($archivo)) {
    unlink($archivo);
}

// Eliminar el registro de la base de datos
$stmt = $conexion->prepare("DELETE FROM entrega_tareas WHERE idEntregaTareas = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// Obtener los registros actualizados
$registro = mysqli_query($conexion, "SELECT entrega_tareas.idEntregaTareas as id, 
           docentes.NombresDocente, 
           docentes.ApellidosDocente,
           CONCAT(estudiantes.NombresEstudiante, ' ', estudiantes.ApellidosEstudiante) as Estudiante, 
           asignaturas.NombreAsignatura as Asignatura,  
           entrega_tareas.Descripcion as Descripcion, 
           entrega_tareas.CodigoEnvioTarea as CodigoEnvio, 
           entrega_tareas.Archivo as Archivo
    FROM entrega_tareas 
    INNER JOIN estudiantes ON entrega_tareas.idEstudiante = estudiantes.idEstudiante 
    INNER JOIN asignaciones ON entrega_tareas.idAsignatura = asignaciones.idAsignatura
    INNER JOIN asignaturas ON asignaciones.idAsignatura = asignaturas.idAsignatura
    INNER JOIN docentes ON asignaciones.idDocente = docentes.idDocente
    WHERE asignaciones.idDocente = '$codigo'
    ORDER BY entrega_tareas.idEntregaTareas ASC
");

echo '<table class="table table-striped table-condensed table-hover table-responsive ">
        <tr>                
        <!--<th width="15%">Código Tarea</th> -->
            <th width="15%">Estudiante</th>
            <th width="15%">Asignatura</th>
            <th width="15%">Descripción Tarea</th>
            <th width="15%">Código Estudiante</th> 
            <th width="15%">Archivo</th>                  
            <th width="10%">Ver</th>
        </tr>';

        if(mysqli_num_rows($registro) > 0){
            while($registro2 = mysqli_fetch_array($registro)){
                // Concatenar el nombre completo del docente
                $nombreDocente = $registro2['NombresDocente'] . ' ' . $registro2['ApellidosDocente'];
        
                echo '<tr>
                    <!--<td>'.$registro2['id'].'</td>  -->
                        <td>'.$registro2['Estudiante'].'</td>
                        <td>'.$registro2['Asignatura'].'</td>
                        <td>'.$registro2['Descripcion'].'</td>
                        <td>'.$registro2['CodigoEnvio'].'</td>
                        <td>
                            <a href="javascript:void(0);" style="text-decoration: none;" onclick="return false;">
                                '.$registro2['Archivo'].' 
                            </a>
                        </td>        
                
                 <td> 
                    <a href="../estudiantes/entrega_tareas/pdf/archivos/'.$registro2['Archivo'].'" target="_blank"> 
                        <img src="../docentes/images/verArchivo.png" width="25" height="25" alt="Ver Archivo" title="Ver Archivo" />
                    </a> 
                    <a href="javascript:eliminarRegistro(' . $registro2['id'] . ');">
                        <img src="images/borrar.png" width="25" height="25" alt="Eliminar" title="Eliminar" />
                    </a>                                      
                </td>
            </tr>';
    }
} else {
    echo '<tr>
            <td colspan="7" style="text-align:center; color:red;">No hay tareas enviadas.</td>
          </tr>';
}

echo '</table>';
?>