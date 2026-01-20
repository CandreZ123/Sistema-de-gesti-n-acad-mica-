<?php
include('../../admin/conexion.php');
session_start();

if (!isset($_SESSION["Codigo"])) {
    die("Acceso denegado.");
}

$codigo = $_SESSION["Codigo"];

// Primero obtenemos el grupo del estudiante
$grupo_query = mysqli_query($conexion, "SELECT idGrupo FROM estudiantes WHERE idEstudiante = '$codigo'");
$grupo_data = mysqli_fetch_assoc($grupo_query);
$idGrupo = $grupo_data['idGrupo'];

$dato = isset($_POST['dato']) ? mysqli_real_escape_string($conexion, $_POST['dato']) : '';

$sql = "SELECT 
      pt.idPlanificacion as id, 
      CONCAT(d.NombresDocente, ' ', d.ApellidosDocente) as Docente,  
      a.NombreAsignatura as Asignatura, 
      pt.Unidad as Unidad, 
      pt.Tarea as Tarea, 
      pt.DescripcionTarea as TareaD, 
      pt.FechaPublicacion as FechaPublicacion, 
      pt.FechaPresentacion as FechaPresentacion, 
      pt.CodigoTarea as CodigoTarea,
      pt.archivo as archivo
FROM planificacion_tareas pt
INNER JOIN docentes d ON pt.idDocente = d.idDocente 
INNER JOIN asignaturas a ON pt.idAsignatura = a.idAsignatura
INNER JOIN asignaciones asig ON pt.idAsignatura = asig.idAsignatura
WHERE asig.idGrupo = '$idGrupo'";  // Filtro por grupo del estudiante

// Si se escribió algo, buscar en varios campos
if (!empty($dato)) {
    $sql .= " AND (
        CONCAT(d.NombresDocente, ' ', d.ApellidosDocente) LIKE '%$dato%' OR
        a.NombreAsignatura LIKE '%$dato%' OR
        pt.Unidad LIKE '%$dato%' OR
        pt.Tarea LIKE '%$dato%' OR
        pt.DescripcionTarea LIKE '%$dato%' OR
        pt.CodigoTarea LIKE '%$dato%'
    )";
}

$sql .= " ORDER BY pt.idPlanificacion ASC";

$registro = mysqli_query($conexion, $sql);

if (!$registro) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

// Aquí empieza la tabla
echo '<table class="table table-striped table-condensed table-hover table-responsive">
        	<tr>
                <th width="15%">Docente</th> 
                <th width="10%">Asignatura</th>
                <th width="10%">Unidad</th>
                <th width="10%">Tarea</th>
                <th width="20%">Descripción de Tarea</th>  
                <th width="10%">Fecha Publicación</th>  
                <th width="10%">Fecha Presentación</th>
                <th width="15%">Archivo</th>              
            </tr>';

$contador = 0; // inicializar contador

if (mysqli_num_rows($registro) > 0) {
    while ($registro2 = mysqli_fetch_assoc($registro)) {
        echo '<tr>
                <td>'.$registro2['Docente'].'</td>
                <td>'.$registro2['Asignatura'].'</td>
                <td>'.$registro2['Unidad'].'</td> 
                <td>'.$registro2['Tarea'].'</td> 
                <td>'.$registro2['TareaD'].'</td>  
                <td>'.$registro2['FechaPublicacion'].'</td> 
                <td>'.$registro2['FechaPresentacion'].'</td>';

        if (!empty($registro2['archivo'])) {
            $archivo = basename($registro2['archivo']);
            $rutaArchivo = "http://localhost/Proyecto%20SIAD/docentes/entrega_tareas_estudiantes/pdf/archivos/" . $archivo;
            
            echo '<td><a href="'.$rutaArchivo.'" target="_blank">
            <img src="/Proyecto%20SIAD/docentes/images/verArchivo.png" alt="Ver Archivo" width="25" height="24">
            </a></td>';
        } else {
            echo '<td><span class="text-danger">No disponible</span></td>';
        }

        echo '</tr>';

        $contador++; // sumamos 1 por cada registro mostrado
    }

} else {
    echo '<tr>
              <td colspan="8">No se encontraron tareas asignadas a tu grupo</td>
          </tr>';
}

echo '</table>';
// Aquí mostramos el contador fuera de la tabla
//echo '<div class="contador" style="text-align: right; margin-top: 20px; margin-right: 20px; font-weight: bold; font-size:17px;">
        //  Registros Totales: '.$contador.'
     // </div>';
?>