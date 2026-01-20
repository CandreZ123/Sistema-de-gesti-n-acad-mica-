<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Bogota');
$codigo = $_SESSION["Codigo"];
include __DIR__ . '/../admin/conexion.php';

$tipo = 'tareas';
$ahora = date('Y-m-d H:i:s');

// Verificar si ya hay una entrada para este estudiante y este tipo
$existe = mysqli_query($conexion, "
    SELECT id FROM notificaciones_vistas 
    WHERE estudiante_id = '$codigo' AND tipo = '$tipo'
");

if (mysqli_num_rows($existe) > 0) {
    // Ya existe: actualizamos la visita
    mysqli_query($conexion, "
        UPDATE notificaciones_vistas 
        SET ultima_visita = '$ahora', leido = 1 
        WHERE estudiante_id = '$codigo' AND tipo = '$tipo'
    ");
} else {
    // No existe: insertamos nuevo registro
    mysqli_query($conexion, "
        INSERT INTO notificaciones_vistas (estudiante_id, tipo, ultima_visita, fecha_creacion, contador, leido) 
        VALUES ('$codigo', '$tipo', '$ahora', '$ahora', 0, 1)
    ");
}

if(isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 3) {
        $user = $_SESSION['NombreUsuario'];
        $codigo = $_SESSION["Codigo"];
        
        // Consulta para datos del estudiante
        $consulta = mysqli_query($conexion, "SELECT Foto FROM estudiantes WHERE idEstudiante = $codigo");                  
        while($filas = mysqli_fetch_array($consulta)){
            $foto = $filas['Foto'];                           
        }

        $consulta2 = mysqli_query($conexion, "SELECT CONCAT(NombresEstudiante, ' ', ApellidosEstudiante) as Estudiante FROM estudiantes WHERE idEstudiante = $codigo"); 
        while($filas2 = mysqli_fetch_array($consulta2)){
            $estudiante = $filas2['Estudiante'];                           
        }

        // Obtener el grupo del estudiante
        $grupo_estudiante = mysqli_fetch_assoc(mysqli_query($conexion, 
            "SELECT idGrupo FROM estudiantes WHERE idEstudiante = '$codigo'"));
        $idGrupo = $grupo_estudiante['idGrupo'];

        // Consulta para tareas recibidas agrupadas por docente y asignatura
        $consultaTareas = "SELECT 
                            d.idDocente,
                            CONCAT(d.NombresDocente, ' ', d.ApellidosDocente) AS docente,
                            a.NombreAsignatura AS asignatura,
                            COUNT(pt.idPlanificacion) AS total_tareas,
                            GROUP_CONCAT(DISTINCT pt.tarea SEPARATOR ', ') AS descripciones_tareas
                          FROM planificacion_tareas pt
                          JOIN asignaciones asi ON pt.idAsignatura = asi.idAsignatura
                          JOIN docentes d ON asi.idDocente = d.idDocente
                          JOIN asignaturas a ON pt.idAsignatura = a.idAsignatura
                          JOIN grupos g ON asi.idGrupo = g.idGrupo
                          WHERE asi.idGrupo = '$idGrupo'
                          GROUP BY d.idDocente, a.NombreAsignatura
                          ORDER BY d.NombresDocente, a.NombreAsignatura";
        
        $resultTareas = mysqli_query($conexion, $consultaTareas);
        if(!$resultTareas) {
            die("Error en consultaTareas: " . mysqli_error($conexion));
        }

        // Contar total de tareas recibidas
        $recibidas = mysqli_num_rows(mysqli_query($conexion,
            "SELECT pt.* FROM planificacion_tareas pt 
            INNER JOIN asignaciones a ON pt.idAsignatura = a.idAsignatura
            WHERE a.idGrupo = '$idGrupo'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>ITST Tareas recibidas</title>
    <link rel="shortcut icon" href="../imagenes/favicon.ico" type="image/x-icon">
    <link href="../admin/css/bootstrap.css" rel="stylesheet">
    <link href="../../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.js"></script>
    <script src="../js/back-to-top.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="tareas_recibidas/myjava.js"></script>
</head>
<body>
    <?php include('menu_inicio_estudiante.php'); ?>
    <br><br><br><br><br><br>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-md-3"><img src="../" width="80" height="80" class="img-responsive"></div>
                <div class="col-md-6">              
                    <img src="../imagenes/Estudi.png" class="img-responsive">
                </div>
                <div class="col-md-3">
                    <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                    <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
                </div> 
            </div>
            <div class="col-lg-12">              
                <ol class="breadcrumb">
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="estudiantes.php">Estudiantes</a></li>
                    <li class="active">Tareas Recibidas</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <?php include('menu_estudiante.php'); ?>
            <div class="col-md-9">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <center><h4><b><i class="glyphicon glyphicon-list-alt"></i> Mis Tareas Recibidas</b></h4></center>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-4"><h4>Buscar Tarea:</h4></div>
                            <div class="col-md-5">
                                <input type="text" name="s" id="bs-prod" class="form-control" placeholder="Escribe el Código de la Tarea">
                            </div>
                            <br><br>
                            
                            <!-- Sección de Tareas Recibidas de Docentes -->
                            <div class="col-md-12">
                                <div class="panel panel-info" style="margin-top: 15px; margin-bottom: 15px;">
                                    <div class="panel-heading">
                                        <h4><b>📌 Tareas Recibidas de Docentes</b></h4>
                                    </div>
                                    <div class="panel-body">
                                        <?php if(mysqli_num_rows($resultTareas) > 0): ?>
                                            <?php 
                                            $totalGeneral = 0;
                                            while($rowTareas = mysqli_fetch_assoc($resultTareas)): 
                                                $totalGeneral += $rowTareas['total_tareas'];
                                            ?>
                                                <div class="alert alert-info" style="padding: 10px; margin-bottom: 10px;">
                                                    <strong>👨‍🏫 <?php echo htmlspecialchars($rowTareas['docente']); ?></strong> 
                                                    (<?php echo htmlspecialchars($rowTareas['asignatura']); ?>): 
                                                    <?php echo $rowTareas['total_tareas']; ?> tarea(s)
                                                    <br>
                                                    <small class="text-muted">
                                                        <strong>Temas:</strong> <?php echo htmlspecialchars($rowTareas['descripciones_tareas']); ?>
                                                    </small>
                                                </div>
                                            <?php endwhile; ?>
                                            <div class="alert alert-success" style="padding: 10px;">
                                                <strong>✅ Total:</strong> <?php echo $totalGeneral; ?> tareas recibidas
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-warning">
                                                No has recibido tareas de ningún docente aún.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="registros" id="agrega-registros"></div>
                            <div class="col-md-6" style="text-align: left;">
                                <center>
                                    <ul class="pagination" id="pagination"></ul>
                                </center>
                            </div>
                            <div class="col-md-6">
                                <center>
                                    <h4 style="font-weight: bold;"> 
                                        <?php echo "<b>Registros Totales: $recibidas</b>"; ?>
                                    </h4>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
    } else {
        echo '<script> alert("No Tienes los permisos para acceder a esta pagina.");</script>';
        echo '<script> window.location="../login.php"; </script>';
    }
} else {
    echo '<script> window.location="../login.php"; </script>';
}
?>