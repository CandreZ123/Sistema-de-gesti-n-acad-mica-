<?php
include('../../admin/conexion.php');
session_start();
$codigo = $_SESSION["Codigo"];
$tareasPorEstudiante = [];



// CONSULTA CON NOMBRE DE GRUPO
$registro = mysqli_query($conexion, "
    SELECT 
        entrega_tareas.idEntregaTareas as id, 
        CONCAT(estudiantes.NombresEstudiante, ' ', estudiantes.ApellidosEstudiante) as Estudiante, 
        grupos.NombreGrupo as Grupo,
        asignaturas.NombreAsignatura as Asignatura,  
        entrega_tareas.Descripcion as Descripcion, 
        entrega_tareas.CodigoEnvioTarea as CodigoEnvio, 
        entrega_tareas.Archivo as Archivo
    FROM entrega_tareas 
    INNER JOIN estudiantes ON entrega_tareas.idEstudiante = estudiantes.idEstudiante 
    INNER JOIN grupos ON estudiantes.idGrupo = grupos.idGrupo
    INNER JOIN asignaturas ON entrega_tareas.idAsignatura = asignaturas.idAsignatura
    WHERE entrega_tareas.idDocente = '$codigo'
    ORDER BY entrega_tareas.idEntregaTareas DESC
");

echo '<table class="table table-striped table-condensed table-hover table-responsive">
        <tr>
            <th>Estudiante</th>
            <th>Grupo</th>
            <th>Asignatura</th>
            <th>Descripción Tarea</th>
            <th>Código</th> 
            <th>Archivo</th>                  
            <th>Ver</th>
        </tr>';

if (mysqli_num_rows($registro) > 0) {
    while ($registro2 = mysqli_fetch_array($registro)) {
        $claveEstudiante = $registro2['Estudiante'] . ' (' . $registro2['Asignatura'] . ' - Grupo ' . $registro2['Grupo'] . ')';

        if (isset($tareasPorEstudiante[$claveEstudiante])) {
            $tareasPorEstudiante[$claveEstudiante]++;
        } else {
            $tareasPorEstudiante[$claveEstudiante] = 1;
        }

        echo '<tr>
                <td>' . $registro2['Estudiante'] . '</td>
                <td>' . $registro2['Grupo'] . '</td>
                <td>' . $registro2['Asignatura'] . '</td>
                <td>' . $registro2['Descripcion'] . '</td>
                <td>' . $registro2['CodigoEnvio'] . '</td>
                <td>' . $registro2['Archivo'] . '</td>                 
               <td style="white-space: nowrap;">
                    <a href="../estudiantes/entrega_tareas/pdf/archivos/' . $registro2['Archivo'] . '" target="_blank" style="margin-right: 5px; display: inline-block;">
                        <img src="../docentes/images/verArchivo.png" width="25" height="25" alt="Ver Archivo" title="Ver Archivo">
                    </a> 
                    <a href="javascript:eliminarRegistro(' . $registro2['id'] . ');" style="display: inline-block;">
                        <img src="../docentes/images/borrar.png" width="25" height="25" alt="Eliminar" title="Eliminar">
                    </a>
               </td>
            </tr>';
    }
} else {
    echo '<tr><td colspan="7" style="text-align:center; color:red;">🚫 No hay tareas enviadas.</td></tr>';
}

echo '</table>';

