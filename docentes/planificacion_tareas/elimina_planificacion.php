<?php
include('../../admin/conexion.php');

session_start();
$codigo = $_SESSION["Codigo"];

$id = $_POST['id'];

// Obtener la ruta del archivo antes de eliminar el registro
$stmt = $conexion->prepare("SELECT archivo FROM planificacion_tareas WHERE idPlanificacion = ?");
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
$stmt = $conexion->prepare("DELETE FROM planificacion_tareas WHERE idPlanificacion = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// Obtener los registros actualizados
$registro = mysqli_query($conexion, "SELECT planificacion_tareas.idPlanificacion as id, 
    numeros_asignaciones.numeroAsignado as Numero, 
    asignaturas.NombreAsignatura as Asignatura, 
    planificacion_tareas.Unidad as Unidad, 
    planificacion_tareas.DescripcionUnidad as UnidadD,  
    planificacion_tareas.Tarea as Tarea, 
    planificacion_tareas.DescripcionTarea as TareaD, 
    planificacion_tareas.FechaPublicacion as FechaPu, 
    planificacion_tareas.FechaPresentacion as FechaPre,
    planificacion_tareas.CodigoTarea as Codigo,
    planificacion_tareas.archivo as Archivo
FROM planificacion_tareas 
INNER JOIN numeros_asignaciones ON planificacion_tareas.idNumeroAsignacion = numeros_asignaciones.idNumeroAsignacion 
INNER JOIN asignaturas ON planificacion_tareas.idAsignatura = asignaturas.idAsignatura
WHERE planificacion_tareas.idDocente = '$codigo' 
ORDER BY planificacion_tareas.idPlanificacion ASC");

echo '<table class="table table-striped table-condensed table-hover table-responsive">
    <tr>
    <!--<th width="10%">Numero Asignado</th> -->  
        <th width="15%">Asignatura</th> 
        <th width="15%">Unidad</th>
        <th width="7%">Desc. Unidad</th>
        <th width="8%">Tarea</th>        
        <th width="15%">Desc. Tarea</th>
        <th width="10%">Fecha Publicacion</th>
        <th width="10%">Fecha Presentacion</th>
        <th width="10%">Codigo</th>
        <th width="10%">Archivo</th>
        <th width="10%">Opciones</th>
    </tr>';

if (mysqli_num_rows($registro) > 0) {
    while ($registro2 = mysqli_fetch_array($registro)) {
        echo '<tr>
        <!--<td>'.$registro2['Numero'].'</td>-->
            <td>'.$registro2['Asignatura'].'</td>
            <td>'.$registro2['Unidad'].'</td>
            <td>'.$registro2['UnidadD'].'</td>
            <td>'.$registro2['Tarea'].'</td>
            <td>'.$registro2['TareaD'].'</td>
            <td>'.$registro2['FechaPu'].'</td>
            <td>'.$registro2['FechaPre'].'</td>
            <td>'.$registro2['Codigo'].'</td>';
            
               // Mostrar enlace de visualización si el archivo existe
        if (!empty($registro2['Archivo'])) {
            // Extrae SOLO el nombre del archivo de la ruta almacenada
            $nombre_archivo = basename($registro2['Archivo']);
            
            // Construye la ruta CORRECTA desde la raíz del proyecto
            $ruta_archivo = '/Proyecto SIAD/docentes/entrega_tareas_estudiantes/pdf/archivos/' . rawurlencode($nombre_archivo);
            
            // Muestra el enlace con una imagen en lugar de texto, y abrir en una nueva pestaña
            echo '<td><a href="'.$ruta_archivo.'" target="_blank">
                    <img src="/Proyecto SIAD/docentes/images/verArchivo.png" alt="Ver archivo" width="25px" height="25px" title="Ver archivo">
                </a></td>';
        } else {
            echo '<td>Sin archivo</td>';
        }


        echo '<td> 
        <a href="planificacion_tareas/edita_planificacion.php?id=' . $registro2['id'] . '" title="Editar">
            <img src="/Proyecto SIAD/docentes/images/lapiz.png" width="25px" height="25px">
        </a>

                <a href="javascript:eliminarRegistro(' . $registro2['id'] . ');">
                    <img src="images/borrar.png" width="25" height="25" alt="Eliminar" title="Eliminar" />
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


        