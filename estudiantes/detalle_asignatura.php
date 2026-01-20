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

if(isset($_GET['id'])) {
    $id_asignatura = $_GET['id'];
    $codigo_estudiante = $_SESSION['Codigo'];
    
    // Consulta para obtener detalles de la asignatura
    $asignatura = mysqli_fetch_assoc(mysqli_query($conexion, 
        "SELECT * FROM asignaturas 
         WHERE idAsignatura = '$id_asignatura'"));
    
    // Consulta para obtener el docente asignado y su información
    $docente_query = mysqli_query($conexion,
        "SELECT d.NombresDocente, d.ApellidosDocente, d.CelularDocente, d.CorreoDocente,
                g.NombreGrupo, a.dia, h.* 
         FROM docentes d
         JOIN asignaciones a ON d.idDocente = a.idDocente
         JOIN grupos g ON a.idGrupo = g.idGrupo
         LEFT JOIN horarios h ON a.idHorario = h.idHorario
         WHERE a.idAsignatura = '$id_asignatura'
         AND a.idGrupo = '$idGrupo'
         AND a.Estado = 'Activo'");
    
    $docente = mysqli_fetch_assoc($docente_query);
    
    // Verificar que el estudiante está inscrito en esta asignatura
    $verificar = mysqli_num_rows(mysqli_query($conexion,
        "SELECT * FROM inscripciones_asignaturas
         WHERE idEstudiante = '$codigo_estudiante'
         AND idAsignatura = '$id_asignatura'"));
    
    if($verificar == 0) {
        die("No estás inscrito en esta asignatura");
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detalles de Asignatura</title>
    <link href="../admin/css/bootstrap.css" rel="stylesheet">
    <link href="../admin/css/font-awesome.css" rel="stylesheet">
    <style>
        .info-box {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
            background-color: #f9f9f9;
        }
        .info-title {
            color: #337ab7;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-top: 0;
        }
    </style>
</head>
<body>
     <?php include('menu_inicio_estudiante.php'); ?>
    <br><br><br><br><br><br>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-md-3"><img src="../imagenes/" width="80" height="80" class="img-responsive"></div>
                <div class="col-md-6"><img src="../imagenes/banerEst.png" class="img-responsive"></div>
                <div class="col-md-3">
                    <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                    <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
                </div> 
            </div>
            <div class="col-lg-12">              
                <ol class="breadcrumb">
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="estudiantes.php">Estudiantes</a></li>
                    <li><a href="inscribir_asignatura.php">Mis Asignaturas</li>
                    <li class="active">Detalle Asignatura</li>
                </ol>
            </div>
        </div> 
    <div class="container">
        <?php include('menu_estudiante.php'); ?>

   <!-- Content Column -->
            <div class="col-md-9">
                <h3>Bienvenido Estudiante : <b style="color:green;"><?php echo $estudiante; ?></b></h3>
                <p>En esta sección podrá ver los detalles de cada asignatura.</p>

                <div class="info-box">
                    <h3 class="info-title">Detalles de: <?php echo $asignatura['NombreAsignatura']; ?></h3>
                  
                </div>

                <?php if($docente): ?>
                <div class="info-box">
                    <h3 class="info-title">Información del Docente</h3>
                    <p><strong>Nombre:</strong> <?php echo $docente['NombresDocente'].' '.$docente['ApellidosDocente']; ?></p>
                    <p><strong>Celular:</strong> <?php echo $docente['CelularDocente']; ?></p>
                    <p><strong>Correo:</strong> <?php echo $docente['CorreoDocente']; ?></p>
                    <p><strong>Grupo:</strong> <?php echo $docente['NombreGrupo']; ?></p>
                    
                    <?php if(!empty($docente['dia'])): ?>
                    <p><strong>Día:</strong> <?php echo $docente['dia']; ?></p>
                    <?php endif; ?>
                    
                    <?php if(!empty($docente['HoraInicio']) && !empty($docente['HoraFin'])): ?>
                    <p><strong>Horario:</strong> <?php echo $docente['HoraInicio'].' - '.$docente['HoraFin']; ?></p>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <div class="alert alert-warning">
                    No se ha asignado docente para esta asignatura en tu grupo.
                </div>
                <?php endif; ?>
                   
                <a href="inscribir_asignatura.php" class="btn btn-primary">Volver a Mis Asignaturas</a>
                 
            </div>
            
        </div>
    </div>
    <br>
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
}
?>