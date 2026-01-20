<?php
include('../../admin/conexion.php');

session_start();
$codigo = $_SESSION["Codigo"];
$dato = $_POST['dato'];

if (isset($_POST['dato'])) {  
    $busqueda = mysqli_real_escape_string($conexion, $_POST['dato']);

$sql = "SELECT idPlanificacion, idAsignatura, unidad, descripcionUnidad, CodigoTarea 
FROM planificacion_tareas 
WHERE desccrpcionUnidad LIKE '%$busqueda%' 
OR idPlanificacion LIKE '%$busqueda%'";


$registro = mysqli_query($conexion, "SELECT 
                                        pt.idPlanificacion as id, 
                                        na.numeroAsignado as Numero, 
                                        a.NombreAsignatura as Asignatura,
                                        g.NombreGrupo as Grupo,
                                        pt.Unidad as Unidad, 
                                        pt.DescripcionUnidad as UnidadD,  
                                        pt.Tarea as Tarea, 
                                        pt.DescripcionTarea as TareaD, 
                                        DATE_FORMAT(pt.FechaPublicacion, '%d/%m/%Y %H:%i') as FechaPu, 
                                        DATE_FORMAT(pt.FechaPresentacion, '%d/%m/%Y %H:%i') as FechaPre,
                                        pt.CodigoTarea as Codigo,
                                        pt.archivo as Archivo 
                                    FROM planificacion_tareas pt
                                    INNER JOIN numeros_asignaciones na ON pt.idNumeroAsignacion = na.idNumeroAsignacion 
                                    INNER JOIN asignaturas a ON pt.idAsignatura = a.idAsignatura
                                    INNER JOIN asignaciones asi ON a.idAsignatura = asi.idAsignatura
                                    INNER JOIN grupos g ON asi.idGrupo = g.idGrupo
                                    WHERE (pt.CodigoTarea LIKE '%$dato%' 
                                           OR a.NombreAsignatura LIKE '%$dato%'
                                           OR g.NombreGrupo LIKE '%$dato%'
                                           OR pt.Tarea LIKE '%$dato%'
                                           OR pt.Unidad LIKE '%$dato%'
                                           OR pt.DescripcionUnidad LIKE '%$dato%'
                                           OR pt.DescripcionTarea LIKE '%$dato%')
                                    AND pt.idDocente = '$codigo' 
                                    ORDER BY g.NombreGrupo, a.NombreAsignatura, pt.FechaPublicacion DESC");
echo '<table class="table table-striped table-condensed table-hover table-responsive">
        <tr>
       <!-- <th width="10%">Numero Asignado</th> --> 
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
          <!--  <td>' . $registro2['Numero'] . '</td> -->
                <td>' . $registro2['Asignatura'] . '</td>
                <td>' . $registro2['Unidad'] . '</td>
                <td>' . $registro2['UnidadD'] . '</td>
                <td>' . $registro2['Tarea'] . '</td>
                <td>' . $registro2['TareaD'] . '</td>
                <td>' . $registro2['FechaPu'] . '</td>
                <td>' . $registro2['FechaPre'] . '</td>
                <td>' . $registro2['Codigo'] . '</td>';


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

}
?>
