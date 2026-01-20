<?php
session_start();
include '../admin/conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
     if ($_SESSION["NivelUsuario"] == 2) {
            $user = $_SESSION['NombreUsuario'];
            $codigo = $_SESSION["Codigo"];

            date_default_timezone_set('America/Bogota'); // Establece zona horaria

            $tipo = 'entregas';
            $ahora = date('Y-m-d H:i:s');

            // Verifica si ya existe una notificación
            $check = mysqli_query($conexion, "
                SELECT id FROM notificaciones_docentes 
                WHERE docente_id = '$codigo' AND tipo = '$tipo'
            ");

            if (mysqli_num_rows($check) > 0) {
                // Actualiza ultima_visita
                mysqli_query($conexion, "
                    UPDATE notificaciones_docentes 
                    SET ultima_visita = '$ahora', leido = 1 
                    WHERE docente_id = '$codigo' AND tipo = '$tipo'
                ");
            } else {
                // Inserta nueva entrada
                mysqli_query($conexion, "
                    INSERT INTO notificaciones_docentes (docente_id, tipo, ultima_visita, fecha_creacion, leido) 
                    VALUES ('$codigo', '$tipo', '$ahora', '$ahora', 1)
                ");
            }

        ?>
           <?php 
          $consulta1="select idNumeroAsignacion, numeroAsignado FROM numeros_asignaciones";
          $numero=mysqli_query($conexion,$consulta1);

            $consulta=mysqli_query($conexion,"select Foto from docentes where idDocente = $codigo");                  
                while($filas=mysqli_fetch_array($consulta)){
                         $foto=$filas['Foto'];                           
                 }

                 $consulta2 = mysqli_query($conexion,"select concat(NombresDocente, ' ', ApellidosDocente) as Docente from docentes where idDocente = $codigo"); 
                 while($filas2=mysqli_fetch_array($consulta2)){
                         $docente=$filas2['Docente'];                           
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
    <title>ITST Ver Tareas</title>
     <link rel="shortcut icon" href="../imagenes/favicon.ico" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.js"></script>
    <script src="../js/back-to-top.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="ver_tarea_estudiante/myjava.js"></script>
    <style>
        .panel-body {
            padding: 20px;
        }
        .search-box {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .summary-box {
            margin-bottom: 20px;
        }
        .total-records-box {
            margin-top: 20px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 4px;
            border: 1px solid #ddd;
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <?php include('menu_inicio_docente.php'); ?>
    
    <div class="container" style="margin-top: 70px;">
        <!-- Encabezado -->
        <div class="row">
            <div class="col-md-3">
                <img src="../imagenes/" width="80" height="80" class="img-responsive">
            </div>
            <div class="col-md-6 text-center">              
                <img src="../imagenes/Docen.png" class="img-responsive">
            </div>
            <div class="col-md-3 ">
                <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
            </div>
        </div>
        
        <!-- Migas de pan -->
        <div class="row">
            <div class="col-lg-12">
                <ol class="breadcrumb">
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="docentes.php">Docentes</a></li>
                    <li class="active">Tarea de los Estudiantes</li>
                </ol>
            </div>
        </div>

        <div class="row">
            <!-- Menú lateral -->
            <?php include('menu_docente.php'); ?>
            
            <!-- Contenido principal -->
            <div class="col-md-9">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <center><h4><b>Tareas Recibidas</b></h4></center>
                    </div>
                    
                    <div class="panel-body">
                        <!-- Buscador -->
                        <div class="search-box">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Buscar Tarea:</h4>
                                    <input type="text" name="s" id="bs-prod" class="form-control" placeholder="Escribir el Código de la Tarea">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Resumen de tareas -->
                        <div class="alert alert-info summary-box">
                            <?php
                            // Consulta para contar las tareas recibidas
                            $query_count = "SELECT COUNT(*) as total, 
                                            GROUP_CONCAT(DISTINCT CONCAT(e.NombresEstudiante, ' ', e.ApellidosEstudiante) SEPARATOR ', ') as estudiantes,
                                            GROUP_CONCAT(DISTINCT a.NombreAsignatura SEPARATOR ', ') as asignaturas
                                            FROM entrega_tareas et
                                            INNER JOIN estudiantes e ON et.idEstudiante = e.idEstudiante
                                            INNER JOIN asignaturas a ON et.idAsignatura = a.idAsignatura
                                            WHERE et.idDocente = $codigo";
                            
                            $result_count = mysqli_query($conexion, $query_count);
                            $row_count = mysqli_fetch_assoc($result_count);
                            
                            if($row_count['total'] > 0) {
                                echo '<h4><b>📌 Tareas enviadas por estudiantes:</b></h4>';
                                echo '<p><i class="fa fa-user"></i> <b>Estudiantes:</b> ' . $row_count['estudiantes'] . '</p>';
                                echo '<p><i class="fa fa-book"></i> <b>Asignaturas:</b> ' . $row_count['asignaturas'] . '</p>';
                                echo '<p><i class="fa fa-check-circle" style="color:green;"></i> <b>Total de tareas enviadas:</b> ' . $row_count['total'] . '</p>';
                            } else {
                                echo '<h4><b>📌 Tareas enviadas por estudiantes:</b></h4>';
                                echo '<p>No se han recibido tareas de estudiantes aún.</p>';
                            }
                            ?>
                        </div>
                        
                        <!-- Resultados de búsqueda -->
                        <div class="registros" id="agrega-registros"></div>
                        
                        <!-- Paginación -->
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <ul class="pagination" id="pagination"></ul>
                            </div>
                        </div>
                        
                        <!-- Conteo de registros -->
                        <?php
                        $resultado = $conexion->query("
                        SELECT DISTINCT 
                          et.idEntregaTareas,
                          e.NombresEstudiante,
                          e.ApellidosEstudiante,
                          a.NombreAsignatura,
                          et.descripcion,
                          et.CodigoEnvioTarea,
                          et.archivo
                        FROM entrega_tareas et
                        INNER JOIN estudiantes e ON et.idEstudiante = e.idEstudiante
                        INNER JOIN asignaturas a ON et.idAsignatura = a.idAsignatura
                        WHERE et.idDocente = $codigo
                        ORDER BY et.fecha_entrega DESC
                        ");
                        
                        $numeroRegistros = $resultado->num_rows;
                        ?>
                        <div class="total-records-box">
                            Registros Totales: <?php echo $numeroRegistros; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include('../includes/footer.php'); ?>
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