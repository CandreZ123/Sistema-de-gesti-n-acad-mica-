
<?php
session_start();
include '../admin/conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 4) {
        $user = $_SESSION['NombreUsuario'];
        $codigo = $_SESSION["Codigo"];

        // Inicializamos las variables con valores predeterminados
        $foto = "../imagenes/default.png"; // Imagen por defecto
        $docente = "Usuario desconocido"; // Nombre por defecto

        // Consulta para obtener la foto del estudiante
        $consulta = $conexion->query("SELECT Foto FROM estudiantes WHERE idEstudiante = $codigo");
        if ($filas = $consulta->fetch_array()) {
            $foto = !empty($filas['Foto']) ? $filas['Foto'] : $foto;
        }

        // Consulta para obtener la foto del docente (si aplica)
        $consultaD = $conexion->query("SELECT Foto FROM directivos WHERE idDirectivo = $codigo");
        if ($filas = $consultaD->fetch_array()) {
            $foto = !empty($filas['Foto']) ? $filas['Foto'] : $foto;
        }

        // Consulta para obtener el nombre del docente
        $consultaD2 = $conexion->query("SELECT CONCAT(NombresDirectivo, ' ', ApellidosDirectivo) AS Directivo FROM directivos WHERE idDirectivo = $codigo");
        if ($filas2 = $consultaD2->fetch_array()) {
            $directivo = !empty($filas2['Directivo']) ? $filas2['Directivo'] : $directivo;
        }
        ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>ITST Cambiar Foto</title>
    <link rel="shortcut icon" href="../imagenes/Logo_ITST.png" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
</head>

<body>
    <?php include('menu_inicio_directivo.php'); ?>
    <br><br><br><br>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-md-3">
                    <img src="../imagenes/" width="80" height="80" class="img-responsive">
                </div>
                <div class="col-md-6">         
                    <img src="../imagenes/Directivos.png" class="img-responsive">      
                </div>
                <div class="col-md-3">
                    <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                    <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
            </div>
            </div>

            <div class="col-lg-12">
                <ol class="breadcrumb">
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="directivos.php">Directivos</a></li>
                    <li class="active">Cambiar Foto</li> 
                </ol>
            </div>

            <?php include('menu_directivo.php'); ?>

            <div class="col-md-9">
                <div class="containe">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <div class="btn-group pull-right"></div>
                            <center><h4><b>Cambio de Foto de Usuario</b></h4></center>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div style="margin-left:10px; margin-right:10px;">
                                    <form id="formulario" action="recibir_foto.php" class="form-group" method="post" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="carrera" class="col-md-1 control-label">Foto:</label>
                                                <div class="col-md-9">
                                                    <input type="file" name="foto" id="foto" required="true" class="form-control">
                                                </div>
                                            </div>
                                            <br>
                                            <div style="margin-top: 10px">
                                                <center><input type="submit" value="Cambiar Foto" class="btn btn-success"></center>
                                            </div>         
                                        </div>         
                                    </form>
                                </div>
                            </div>                  
                        </div>
                    </div>
                </div>
            </div>
        </div>
       <hr>
       <hr>

    </div>
    <br><br><br><br><br><br>
    
    <?php
        include($_SERVER['DOCUMENT_ROOT'] . '/Proyecto SIAD/includes/footer.php');
    ?>

    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    
</body>
</html>

<?php
    } else {
        echo '<script> alert("No tienes los permisos para acceder a esta página.");</script>';
        echo '<script> window.location="../login.php"; </script>';
    }
} else {
    echo '<script> window.location="../login.php"; </script>';
}
?>
