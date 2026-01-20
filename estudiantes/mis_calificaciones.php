<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Bogota');
$codigo = $_SESSION["Codigo"];
include __DIR__ . '/../admin/conexion.php';

$tipo = 'notas';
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

             $consulta=mysqli_query($conexion,"select Foto from estudiantes where idEstudiante = $codigo");                  
                while($filas=mysqli_fetch_array($consulta)){
                         $foto=$filas['Foto'];                           
                 }

                 $consulta2 = mysqli_query($conexion,"select concat(NombresEstudiante, ' ', ApellidosEstudiante) as Estudiante from estudiantes where idEstudiante = $codigo"); 
                 while($filas2=mysqli_fetch_array($consulta2)){
                         $estudiante=$filas2['Estudiante'];                           
                 }

        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>ITST Mis Calificaciones</title>
     <link rel="shortcut icon" href="../imagenes/favicon.ico" type="image/x-icon">
    <link href="../admin/css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.js"></script>
    <script src="js/back-to-top.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="mis_calificaciones/myjava.js"></script>
    <style>
        .evaluacion-card {
            border-left: 5px solid;
            margin-bottom: 15px;
        }
        .excelente {
            border-left-color: #28a745;
            background-color: rgba(40, 167, 69, 0.1);
        }
        .bueno {
            border-left-color: #17a2b8;
            background-color: rgba(23, 162, 184, 0.1);
        }
        .regular {
            border-left-color: #ffc107;
            background-color: rgba(255, 193, 7, 0.1);
        }
        .bajo {
            border-left-color: #dc3545;
            background-color: rgba(220, 53, 69, 0.1);
        }
    </style>
</head>
<body>
           <?php
include ('menu_inicio_estudiante.php');
            ?>
       <br><br><br><br>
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
                    <li class="active">Mis Calificaciones</li>
                </ol>
            </div>
        </div> 

        <div class="row">
            <?php include ('menu_estudiante.php'); ?>
            <div class="col-md-9">
                <div class="containe">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <center><h4><b>📊 Mis Calificaciones</b></h4></center>
                        </div>
                        <div class="panel-body">
                             <div class="row">
                                <div class="col-md-3"><h4>Buscar Calificación:</h4></div>
                                <div class="col-md-5">
                                    <input type="text" name="s" id="bs-prod" class="form-control" placeholder="Escriba el Nombre de la Asignatura">
                                </div>
                                <div class="col-md-4">
                                    <a href="reportes/Reporte_Notas.php" target="_blank">
                                        <button class="btn btn-success">
                                            <i class="fa fa-file-pdf-o"></i> Exportar a PDF
                                        </button>
                                    </a>
                                </div>
                            </div>
                            <br><br>
                            <?php
                            // Consulta para obtener las evaluaciones del estudiante con información de docente y asignatura
                            $query_evaluaciones = "SELECT 
                                e.id, e.observaciones, e.unidad, e.tarea, e.puntaje, e.FechaEvaluacion,
                                a.NombreAsignatura,
                                CONCAT(d.NombresDocente, ' ', d.ApellidosDocente) AS Docente,
                                g.NombreGrupo
                            FROM evaluaciones e
                            JOIN asignaturas a ON e.asignatura_id = a.idAsignatura
                            JOIN docentes d ON e.idDocente = d.idDocente
                            JOIN grupos g ON a.IdGrupo = g.idGrupo
                            WHERE e.estudiante_id = $codigo
                            ORDER BY e.FechaEvaluacion DESC";
                            
                            $result_evaluaciones = mysqli_query($conexion, $query_evaluaciones);
                            $total_evaluaciones = mysqli_num_rows($result_evaluaciones);
                            
                            if($total_evaluaciones > 0) {
                                echo "<div class='alert alert-info'>";
                                echo "<h4>📌 Tienes $total_evaluaciones evaluación(es) registrada(s)</h4>";
                                echo "</div>";
                                
                                // Contadores por asignatura
                                $asignaturas = array();
                                
                                while($eval = mysqli_fetch_array($result_evaluaciones)) {
                                    $calificacion = $eval['puntaje'];
                                    $mensaje = "";
                                    $clase = "";
                                    $icono = "";
                                    
                                    // Determinar el mensaje según la calificación (sobre 5)
                                    if($calificacion >= 4.5) {
                                        $mensaje = "¡Excelente trabajo! 🎉";
                                        $clase = "excelente";
                                        $icono = "fa-star";
                                    } elseif($calificacion >= 4.0) {
                                        $mensaje = "Buen trabajo, sigue así 👍";
                                        $clase = "bueno";
                                        $icono = "fa-thumbs-up";
                                    } elseif($calificacion >= 3.0) {
                                        $mensaje = "Puedes mejorar 💪";
                                        $clase = "regular";
                                        $icono = "fa-check-circle";
                                    } else {
                                        $mensaje = "Necesitas reforzar este tema 📚";
                                        $clase = "bajo";
                                        $icono = "fa-exclamation-triangle";
                                    }
                                    
                                    // Contar evaluaciones por asignatura
                                    if(!isset($asignaturas[$eval['NombreAsignatura']])) {
                                        $asignaturas[$eval['NombreAsignatura']] = array(
                                            'count' => 0,
                                            'docente' => $eval['Docente']
                                        );
                                    }
                                    $asignaturas[$eval['NombreAsignatura']]['count']++;
                                    
                                    // Mostrar cada evaluación
                                    echo "<div class='card evaluacion-card $clase'>";
                                    echo "<div class='card-body'>";
                                    echo "<div class='row'>";
                                    echo "<div class='col-md-8'>";
                                    echo "<h5><i class='fa $icono'></i> {$eval['NombreAsignatura']} - {$eval['unidad']}</h5>";
                                    echo "<p><strong>Tarea:</strong> {$eval['tarea']}</p>";
                                    echo "<p><strong>Docente:</strong> {$eval['Docente']}</p>";
                                    echo "<p><strong>Grupo:</strong> {$eval['NombreGrupo']}</p>";
                                    echo "</div>";
                                    echo "<div class='col-md-4 text-right'>";
                                    echo "<h3 class='text-" . str_replace('e', '', $clase) . "'><strong>{$eval['puntaje']}/5.00</strong></h3>";
                                    echo "<small class='text-muted'>{$eval['FechaEvaluacion']}</small>";
                                    echo "</div>";
                                    echo "</div>";
                                    echo "<div class='alert alert-" . str_replace('e', '', $clase) . "'>";
                                    echo "<strong>📌 Comentario del docente:</strong> {$eval['observaciones']}";
                                    echo "<br><strong>💡 Mensaje:</strong> $mensaje";
                                    echo "</div>";
                                    echo "</div>";
                                    echo "</div>";
                                }
                                
                                // Resumen por asignatura
                                echo "<div class='panel panel-default'>";
                                echo "<div class='panel-heading'><h4>📚 Resumen por Asignatura</h4></div>";
                                echo "<div class='panel-body'>";
                                foreach($asignaturas as $asig => $data) {
                                    echo "<p>👨‍🏫 <strong>{$data['docente']}</strong> ({$asig}): {$data['count']} evaluación(es)</p>";
                                }
                                echo "</div>";
                                echo "</div>";
                                
                            } else {
                                echo "<div class='alert alert-warning'>";
                                echo "<h4>Actualmente no tienes calificaciones registradas.</h4>";
                                echo "<p>Cuando tus docentes evalúen tus trabajos, aparecerán aquí.</p>";
                                echo "</div>";
                            }
                            ?>
                            
                           
                            <div class="registros" style="width:100%;" id="agrega-registros"></div>
                            <div class="col-md-6" style="text-align: left;">
                                <center>
                                    <ul class="pagination" id="pagination"></ul>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
    </div>
</body>
</html>
<?php
     }
     else{
        echo '<script> alert("No Tienes los permisos para acceder a esta pagina.");</script>';
         echo '<script> window.location="../login.php"; </script>';
     }
}else{
 echo '<script> window.location="../login.php"; </script>';
}
?>