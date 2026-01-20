<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Bogota'); // Zona horaria Colombia

$codigo = $_SESSION["Codigo"];
include $_SERVER['DOCUMENT_ROOT'] . "/Proyecto SIAD/admin/conexion.php";

// ==== CONSULTAS ====
$recibidas = mysqli_num_rows(mysqli_query($conexion, "
    SELECT idEntregaTareas 
    FROM entrega_tareas 
    WHERE idDocente = '$codigo'
"));

$enviadas = mysqli_num_rows(mysqli_query($conexion, "
    SELECT pt.CodigoTarea
    FROM planificacion_tareas pt
    JOIN asignaturas a ON pt.idAsignatura = a.idAsignatura
    JOIN asignaciones asi ON a.idAsignatura = asi.idAsignatura
    WHERE pt.idDocente = '$codigo'
"));

$didactico = mysqli_num_rows(mysqli_query($conexion, "
    SELECT CodigoMaterial 
    FROM material_didactico 
    WHERE idDocente = '$codigo'
"));

$evaluaciones = mysqli_num_rows(mysqli_query($conexion, "
    SELECT id 
    FROM evaluaciones 
    WHERE idDocente = '$codigo'
"));

$informe_evaluativo = mysqli_num_rows(mysqli_query($conexion, "
    SELECT id 
    FROM informe_evaluativo 
    WHERE idDocente = '$codigo'
"));

// ==== LÓGICA DE TITILEO ====
$tipo = 'entregas';
$notificacion_entregas_docente = false;

// Última entrega hecha al docente
$ultima_entrega_q = mysqli_query($conexion, "
    SELECT MAX(fecha_entrega) AS ultima
    FROM entrega_tareas 
    WHERE idDocente = '$codigo'
");
$fila_entrega = mysqli_fetch_assoc($ultima_entrega_q);
$fecha_ultima_entrega = $fila_entrega['ultima'] ?? null;

// Última vez que el docente visitó la sección
$visita_docente_q = mysqli_query($conexion, "
    SELECT ultima_visita 
    FROM notificaciones_docentes 
    WHERE docente_id = '$codigo' AND tipo = '$tipo'
");
$datos_visita = mysqli_fetch_assoc($visita_docente_q);
$ultima_visita_docente = $datos_visita['ultima_visita'] ?? null;

// Validar si hay nueva entrega no vista
if (!empty($fecha_ultima_entrega)) {
    if (empty($ultima_visita_docente) || strtotime($fecha_ultima_entrega) > strtotime($ultima_visita_docente)) {
        $notificacion_entregas_docente = true;
    }
}
?>

<style>
  .notificacion-parpadea {
    animation: parpadeo 1s infinite;
    border-radius: 10px;
    padding: 2px 6px;
    display: inline-block;
    min-width: 20px;
    text-align: center;
  }

  @keyframes parpadeo {
    0%   { background-color: #30dbff; box-shadow: 0 0 5px #30dbff; transform: scale(1); }
    50%  { background-color: #78ffdf; box-shadow: 0 0 15px #78ffdf; transform: scale(1.05); }
    100% { background-color: #30dbff; box-shadow: 0 0 5px #30dbff; transform: scale(1); }
  }
</style>

<div class="col-md-3">
    <div class="list-group">
        <a class="list-group-item active">Catalogo del Docente</a>

        <a href="/Proyecto SIAD/docentes/material_didactico.php" class="list-group-item">
            <i class="glyphicon glyphicon-folder-open"></i> &nbsp;&nbsp; Material Didactico
            <span class="label label-warning pull-right"><?php echo $didactico ?></span>              
        </a>

        <a href="/Proyecto SIAD/docentes/planificacion_tarea.php" class="list-group-item">
            <i class="glyphicon glyphicon-file"></i>   &nbsp;&nbsp; Planificacion de Tareas
            <span class="label label-warning pull-right"><?php echo $enviadas ?></span>           
        </a>

        <a href="/Proyecto SIAD/docentes/evaluacion_estudiantes.php" class="list-group-item"> 
            <i class="glyphicon glyphicon-pencil"></i>   &nbsp;&nbsp; Pantalla de Evaluacion
            <span class="label label-warning pull-right"><?php echo $evaluaciones ?></span>      
        </a>

        <a href="/Proyecto SIAD/docentes/ver_tarea_estudiante.php" class="list-group-item"> 
            <i class="glyphicon glyphicon-edit"></i>   &nbsp;&nbsp; Tarea de Estudiantes
            <span class="label label-warning pull-right <?php echo ($notificacion_entregas_docente) ? 'notificacion-parpadea' : ''; ?>">
                <?php echo $recibidas ?>
            </span>              
        </a>

        <a href="/Proyecto SIAD/docentes/Informe_Evaluativo.php" class="list-group-item"> 
            <i class="fa fa-file-text"></i>   &nbsp;&nbsp; Informe Evaluativo
            <span class="label label-warning pull-right"><?php echo $informe_evaluativo ?></span>      
        </a>

        <a href="/Proyecto SIAD/docentes/cambiar_foto.php" class="list-group-item"> 
            <i class="glyphicon glyphicon-user"></i>   &nbsp;&nbsp; Cambiar Foto
        </a>

        <a href="/Proyecto SIAD/docentes/pantalla_reportes.php" class="list-group-item"> 
            <i class="glyphicon glyphicon-list-alt"></i>   &nbsp;&nbsp; Pantalla de Reportes
        </a>
        <br>

        <a class="list-group-item active list-group-item-success">Reportes</a>
        <a href="/Proyecto SIAD/docentes/reportes/Mis_Asignaciones.php" class="list-group-item" target="_blank"><i class="glyphicon glyphicon-chevron-right"></i> &nbsp;&nbsp; Asignaciones por Docente</a>
        <a href="/Proyecto SIAD/docentes/estudiantes_x_asignaturas.php" class="list-group-item"><i class="glyphicon glyphicon-chevron-right"></i> &nbsp;&nbsp; Estudiantes por Asignatura</a>
        <a href="/Proyecto SIAD/docentes/reportes/Tareas _Enviadas_Estudiantes.php" class="list-group-item" target="_blank"><i class="glyphicon glyphicon-chevron-right"></i> &nbsp;&nbsp; Entrega de Tareas</a>
        <a href="/Proyecto SIAD/docentes/reportes/Mis_Materiales_Didacticos.php" class="list-group-item" target="_blank"><i class="glyphicon glyphicon-chevron-right"></i> &nbsp;&nbsp; Material de Aprendizaje</a>
        <a href="/Proyecto SIAD/docentes/reportes/Tareas_Orientadas_Por_Docentes.php" class="list-group-item" target="_blank"><i class="glyphicon glyphicon-chevron-right"></i> &nbsp;&nbsp; Tareas a los Estudiantres</a>
    </div>
</div>
