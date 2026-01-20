<?php

session_start();
include '../admin/conexion.php'; 

$codigo = $_SESSION['Codigo'];

if (!isset($_SESSION['Codigo'])) {
    header("Location: ../login.php");
    exit();
}

$verificarEncuesta = $conexion->query("SELECT * FROM encuesta_pendiente WHERE estudiante_id = $codigo AND respondido = 0");

if ($verificarEncuesta->num_rows > 0) {
    header("Location: responder_encuesta.php");
    exit();
}

if(isset($_SESSION['NombreUsuario'])) {
     if ($_SESSION["NivelUsuario"] == 3) {
            $user = $_SESSION['NombreUsuario'];
            $codigo = $_SESSION["Codigo"];

            $consulta = $conexion->query("SELECT Foto FROM estudiantes WHERE idEstudiante = $codigo");                                   
            $foto = '';
            if ($filas = $consulta->fetch_assoc()) {
                $foto = $filas['Foto'];                           
            }

            $consulta2 = $conexion->query("SELECT CONCAT(NombresEstudiante, ' ', ApellidosEstudiante) AS Estudiante FROM estudiantes WHERE idEstudiante = $codigo"); 
            $estudiante = '';
            if ($filas2 = $consulta2->fetch_assoc()) {
                $estudiante = $filas2['Estudiante'];                           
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

    <title>ITST Estudiantes</title>
    <link href="../admin/css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link rel="shortcut icon" href="../imagenes/Logo_ITST.png" type="image/x-icon">
</head>

<body>
<?php
include ('menu_inicio_estudiante.php');
 ?>

    <!-- Page Content -->
    <div class="container">

        <!-- Page Heading/Breadcrumbs -->
            <br><br><br><br>
            <div class="row">
            <div class="col-lg-12">
            <div class="col-md-3"><img src="../imagenes/" width="80" height="80" class="img-responsive"></div>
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
                    <li class="active">Estudiantes</li>
                </ol>
            </div>
        <!-- /.row -->

        <!-- Content Row -->
    
            <!-- Sidebar Column -->
            <?php
include ('menu_estudiante.php');
 ?>
            <!-- Content Column -->
            <div class="col-md-9">
                <h3>Bienvenido Estudiante : <b style="color:green;"><?php echo $estudiante; ?></b></h3>
                <p>En esta seccion del sistema usted podra inscibir las asignaturas correspondientes a su grado y grupo, ademas de ver y descargar los archivos de apoyo de las clases impartidas, entregar tareas y ver las notas asignadas a estas tareas.</p>

                  <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                    <span class="fa-stack fa-5x">                 
                              <img src="images/Signature.png" class="img-responsive">
                        </span>
                    </div>
                    <div class="panel-body">
                        <h4>Asignaturas</h4>
                        <a href="inscripcion_asignatura.php" class="btn btn-primary"> <i class="glyphicon glyphicon-download"></i>   Entrar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                        <span class="fa-stack fa-5x">
                            <img src="../imagenes/docente1.png" class="img-responsive">
                        </span>
                    </div>
                    <div class="panel-body">
                        <h4>Material de Estudio</h4>
                        <a href="material_didactico.php" class="btn btn-primary"><i class="glyphicon glyphicon-download"></i>  Entrar</a>
                    </div>
                </div>
            </div>
          
            <div class="col-md-3 col-sm-6">
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                        <span class="fa-stack fa-5x">
                             <img src="images/tarea.png" class="img-responsive">
                        </span>
                    </div>
                    <div class="panel-body">
                        <h4>Tareas Asignadas</h4>
                        <a href="tareas_recibidas.php" class="btn btn-primary"><i class="glyphicon glyphicon-download"></i>   Entrar</a>
                    </div>
                </div>
            </div>

              <div class="col-md-3 col-sm-6">
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                        <span class="fa-stack fa-5x">
                               <img src="images/entrega.png" class="img-responsive">
                        </span>
                    </div>
                    <div class="panel-body">
                        <h4>Entregar Tareas</h4>
                        <a href="entrega_tarea.php" class="btn btn-primary"><i class="glyphicon glyphicon-download"></i>   Entrar</a>
                    </div>
                </div>
            </div>

              <div class="col-md-3 col-sm-6">
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                        <span class="fa-stack fa-5x">
                             <img src="../imagenes/docente4.png" class="img-responsive">
                        </span>
                    </div>
                    <div class="panel-body">
                        <h4>Mis Calificaciones</h4>
                        <a href="mis_calificaciones.php" class="btn btn-primary"><i class="glyphicon glyphicon-download"></i>   Entrar</a>
                    </div>
                </div>
            </div>

              <div class="col-md-3 col-sm-6">
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                        <span class="fa-stack fa-5x">
                             <img src="images/estadistica.png" class="img-responsive">
                        </span>
                    </div>
                    <div class="panel-body">
                        <h4>Mi Boletin</h4>
                        <a href="/Proyecto SIAD/estudiantes/boletin.php"  target="_blank" class="btn btn-primary"><i class="glyphicon glyphicon-download"></i>   Entrar</a>
                    </div>
                </div>
            </div>

             <div class="col-md-3 col-sm-6">
                <div class="panel panel-default text-center">
                    <div class="panel-heading">
                        <span class="fa-stack fa-5x">
                             <img src="images/carnet.png" class="img-responsive">
                        </span>
                    </div>
                    <div class="panel-body">
                        <h4>Carnet Estudiantil</h4>
                        <a href="/Proyecto SIAD/estudiantes/Carnet_Estudiantil.php"  target="_blank" class="btn btn-primary"><i class="glyphicon glyphicon-download"></i>   Entrar</a>
                    </div>
                </div>
            </div>

        </div>
            </div>
        </div>
        <!-- /.row -->

        <hr>

        <!-- Footer -->
      

    </div>
    <!-- /.container -->

    <!-- jQuery -->
    <script src="../js/jquery.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>
    <?php
    include('../includes/footer.php');
 ?>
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
