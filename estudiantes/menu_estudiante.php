<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    date_default_timezone_set('America/Bogota'); 
}

$codigo = $_SESSION["Codigo"];
include __DIR__ . '/../admin/conexion.php';

// Obtener grupo
$grupo_estudiante = mysqli_fetch_assoc(mysqli_query($conexion, 
    "SELECT idGrupo FROM estudiantes WHERE idEstudiante = '$codigo'"));
$idGrupo = $grupo_estudiante['idGrupo'] ?? 0;

// Conteo de elementos
$asignaturas = mysqli_num_rows(mysqli_query($conexion, 
    "SELECT a.* FROM asignaturas a
     INNER JOIN inscripciones_asignaturas ia ON a.idAsignatura = ia.idAsignatura
     WHERE ia.idEstudiante = '$codigo'"));

$tareas = mysqli_num_rows(mysqli_query($conexion,
    "SELECT et.idEntregaTareas FROM entrega_tareas et WHERE et.idEstudiante = '$codigo'"));

$recibidas = mysqli_num_rows(mysqli_query($conexion,
    "SELECT pt.* FROM planificacion_tareas pt
     INNER JOIN asignaciones a ON pt.idAsignatura = a.idAsignatura
     WHERE a.idGrupo = '$idGrupo'"));

$consultaTotalMateriales = mysqli_query($conexion, "
    SELECT COUNT(*) as total
    FROM material_didactico md
    JOIN docentes d ON md.idDocente = d.idDocente
    JOIN asignaciones asig ON md.idNumeroAsignacion = asig.idGrupo AND md.idDocente = asig.idDocente
    JOIN asignaturas a ON asig.idAsignatura = a.idAsignatura
    WHERE md.idNumeroAsignacion = $idGrupo
");
$materialRow = mysqli_fetch_assoc($consultaTotalMateriales);
$didactico = $materialRow['total'] ?? 0;

$notas = mysqli_num_rows(mysqli_query($conexion,
    "SELECT e.* FROM evaluaciones e WHERE e.estudiante_id = '$codigo'"));

$calificaciones = mysqli_num_rows(mysqli_query($conexion,
    "SELECT ie.* FROM informe_evaluativo ie WHERE ie.estudiante_id = '$codigo'"));

/* === Notificaciones dinámicas mejoradas === */
$tipos = [
    'tareas' => [
        'query' => "SELECT MAX(pt.FechaPublicacion) as ultima FROM planificacion_tareas pt
                   INNER JOIN asignaciones a ON pt.idAsignatura = a.idAsignatura
                   WHERE a.idGrupo = '$idGrupo'",
        'conteo' => $recibidas,
        'join_query' => "INNER JOIN planificacion_tareas pt ON 1=1
                        INNER JOIN asignaciones a ON pt.idAsignatura = a.idAsignatura
                        AND a.idGrupo = '$idGrupo'"
    ],
    'materiales' => [
        'query' => "SELECT MAX(md.Fecha_subida) as ultima FROM material_didactico md
                    JOIN asignaciones a ON md.idNumeroAsignacion = a.idGrupo AND md.idDocente = a.idDocente
                    WHERE a.idGrupo = '$idGrupo'",
        'conteo' => $didactico
    ],
    'notas' => [
        'query' => "SELECT MAX(FechaEvaluacion) as ultima FROM evaluaciones WHERE estudiante_id = '$codigo'",
        'conteo' => $notas
    ],
    'boletin' => [
        'query' => "SELECT MAX(fecha_fin) as ultima FROM informe_evaluativo WHERE estudiante_id = '$codigo'",
        'conteo' => $calificaciones
    ]
];

$notificaciones = [];

foreach ($tipos as $tipo => $data) {
    $consultaFecha = mysqli_query($conexion, $data['query']);
    $fila = mysqli_fetch_assoc($consultaFecha);
    $ultima_publicacion = $fila['ultima'] ?? null;
    $conteo = $data['conteo'];

    $consultaVisita = mysqli_query($conexion,
        "SELECT ultima_visita FROM notificaciones_vistas
         WHERE estudiante_id = '$codigo' AND tipo = '$tipo'"
    );
    $visto = mysqli_fetch_assoc($consultaVisita);
    $ultima_visita = $visto['ultima_visita'] ?? null;

    $notificaciones[$tipo] = false;

    if ($ultima_publicacion && $ultima_visita) {
        // Comparación directa en formato datetime (más confiable que strtotime)
        $notificaciones[$tipo] = (strtotime($ultima_publicacion) > strtotime($ultima_visita));
        
        // Debug: Verificar las fechas comparadas
        error_log("Tipo: $tipo - Publicación: $ultima_publicacion - Visita: $ultima_visita - Debe parpadear: " . ($notificaciones[$tipo] ? 'Sí' : 'No'));
    } elseif ($ultima_publicacion) {
        // Si hay publicación pero no visita, mostrar notificación
        $notificaciones[$tipo] = true;
    }
}
?>

<!-- CSS efecto mejorado -->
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
    0% { background-color: #30dbff; box-shadow: 0 0 5px #30dbff; transform: scale(1); }
    50% { background-color: #78ffdf; box-shadow: 0 0 15px #78ffdf; transform: scale(1.05); }
    100% { background-color: #30dbff; box-shadow: 0 0 5px #30dbff; transform: scale(1); }
  }
</style>

<div class="col-md-3">
    <div class="list-group">
        <a class="list-group-item active">Catálogo del Estudiante</a>

        <a href="/Proyecto SIAD/estudiantes/inscripcion_asignatura.php" class="list-group-item">
            <i class="glyphicon glyphicon-pencil"></i> &nbsp;&nbsp;Asignaturas 
            <span class="label label-warning pull-right"><?php echo $asignaturas ?></span>
        </a>

        <a href="/Proyecto SIAD/estudiantes/material_didactico.php" class="list-group-item">
            <i class="glyphicon glyphicon-folder-open"></i> &nbsp;&nbsp; Material Didáctico
            <span class="label label-warning pull-right <?php echo ($notificaciones['materiales']) ? 'notificacion-parpadea' : ''; ?>">
                <?php echo $didactico ?>
            </span>    
        </a>

        <a href="/Proyecto SIAD/estudiantes/tareas_recibidas.php" class="list-group-item">
            <i class="glyphicon glyphicon-share"></i> &nbsp;&nbsp; Tareas Asignadas
            <span class="label label-warning pull-right <?php echo ($notificaciones['tareas']) ? 'notificacion-parpadea' : ''; ?>">
                <?php echo $recibidas ?>
            </span>   
        </a>

        <a href="/Proyecto SIAD/estudiantes/entrega_tarea.php" class="list-group-item">
            <i class="glyphicon glyphicon-file"></i> &nbsp;&nbsp; Entrega Tareas
            <span class="label label-warning pull-right"><?php echo $tareas ?></span>
        </a>

        <a href="/Proyecto SIAD/estudiantes/mis_calificaciones.php" class="list-group-item">
            <i class="glyphicon glyphicon-list-alt"></i> &nbsp;&nbsp; Notas de Clases
            <span class="label label-warning pull-right <?php echo ($notificaciones['notas']) ? 'notificacion-parpadea' : ''; ?>">
                <?php echo $notas ?>
            </span>     
        </a>

        <a href="/Proyecto SIAD/estudiantes/boletin.php" target="_blank" class="list-group-item">
            <i class="glyphicon glyphicon-book"></i> &nbsp;&nbsp; Mi Boletín
            <span class="label label-warning pull-right">
                <?php echo $calificaciones ?>
            </span>  
        </a>


        <a href="/Proyecto SIAD/estudiantes/cambiar_foto.php" class="list-group-item">
            <i class="glyphicon glyphicon-user"></i> &nbsp;&nbsp; Cambiar Foto
        </a>
        <br>
    </div>
</div>