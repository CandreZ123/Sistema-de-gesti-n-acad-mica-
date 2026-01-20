<?php
session_start();
include '../admin/conexion.php';

if (!isset($_SESSION['Codigo'])) {
  die("Error: No hay sesión iniciada.");
}

$codigo_estudiante = $_SESSION['Codigo'];

if(isset($_SESSION['NombreUsuario'])) {
     if ($_SESSION["NivelUsuario"] == 3) {
            $user = $_SESSION['NombreUsuario'];
            $codigo = $_SESSION["Codigo"];
            
            // Obtener información básica del estudiante
            $info_estudiante = mysqli_fetch_assoc(mysqli_query($conexion, 
                "SELECT IdGrupo, Foto, CONCAT(NombresEstudiante, ' ', ApellidosEstudiante) as Estudiante 
                 FROM estudiantes 
                 WHERE idEstudiante = '$codigo'"));
                 
            $idGrupo = $info_estudiante['IdGrupo'];
            $foto = $info_estudiante['Foto'];
            $estudiante = $info_estudiante['Estudiante'];
            
            // Obtener solo el número de grupo (sin relación con carrera)
            $info_grupo = mysqli_fetch_assoc(mysqli_query($conexion,
                "SELECT NumeroGrupo FROM grupos WHERE idGrupo = '$idGrupo'"));
            
            $numeroGrupo = $info_grupo['NumeroGrupo'];
            
            // Obtener año académico actual
            $year_actual = date('Y');
            
            // Consulta simplificada para asignaturas del grupo actual
            $asignaturas_inscritas = mysqli_query($conexion, 
                "SELECT a.idAsignatura, a.NombreAsignatura 
                 FROM asignaturas a
                 JOIN inscripciones_asignaturas ia ON a.idAsignatura = ia.idAsignatura
                 WHERE ia.idEstudiante = '$codigo'
                 AND a.IdGrupo = '$idGrupo'
                 ORDER BY a.NombreAsignatura");
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ITST Mis Asignaturas</title>
    <link rel="shortcut icon" href="../imagenes/Logo_ITST.png" type="image/x-icon">
    <link href="../admin/css/bootstrap.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet">
</head>
<body>
    <?php include('menu_inicio_estudiante.php'); ?>
    <br><br><br><br><br><br>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-md-3"><img src="../imagenes/" width="80" height="80" class="img-responsive"></div>
                <div class="col-md-6"><img src="../imagenes/Estudi.png" class="img-responsive"></div>
                <div class="col-md-3">
                    <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                    <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
                </div> 
            </div>
            <div class="col-lg-12">              
                <ol class="breadcrumb">
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="estudiantes.php">Estudiantes</a></li>
                    <li class="active">Mis Asignaturas</li>
                </ol>
            </div>
        </div> 
        
        <div class="row">
            <?php include('menu_estudiante.php'); ?>
            <div class="col-md-9">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h4><b>Información de Mi Grupo</b></h4>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Grupo:</strong> <?php echo $numeroGrupo; ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Año:</strong> <?php echo $year_actual; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h4><b>Mis Asignaturas</b></h4>
                    </div>
                    <div class="panel-body">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Asignatura</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if(mysqli_num_rows($asignaturas_inscritas) > 0) {
                                    while($asig = mysqli_fetch_assoc($asignaturas_inscritas)) {
                                        echo '<tr>
                                            <td>'.$asig['NombreAsignatura'].'</td>
                                            <td>
                                                <a href="detalle_asignatura.php?id='.$asig['idAsignatura'].'" class="btn btn-info btn-xs">
                                                    <i class="fa fa-book"></i> Ver
                                                </a>
                                            </td>
                                        </tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="2">No tienes asignaturas inscritas actualmente</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
   <!-- <?php
        include('../includes/footer.php');
    ?> -->


</body>
</html>
<?php
     } else {
        echo '<script> alert("No tienes permisos para acceder a esta página.");</script>';
        echo '<script> window.location="../login.php"; </script>';
     }
} else {
    echo '<script> window.location="../login.php"; </script>';
}
?>