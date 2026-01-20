<?php
session_start();
include '../admin/conexion.php';

if (isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 2) {
        $user = $_SESSION['NombreUsuario'];
        $codigo = $_SESSION["Codigo"];

        // Verificar si enseña Informática o Riesgos Digitales
        $tienePermisoRiesgos = false;
        $verificarAsignaturas = mysqli_query($conexion, "
            SELECT a.NombreAsignatura 
            FROM asignaciones asi
            INNER JOIN asignaturas a ON asi.idAsignatura = a.idAsignatura
            WHERE asi.idDocente = $codigo
            AND (a.NombreAsignatura LIKE '%Informática%'
                OR a.NombreAsignatura LIKE '%Riesgos Digitales%')
        ");
        if (mysqli_num_rows($verificarAsignaturas) > 0) {
            $tienePermisoRiesgos = true;
        }

        // Foto y nombre
        $foto = '';
        $docente = '';
        $consulta = $conexion->query("SELECT Foto FROM docentes WHERE idDocente = $codigo");
        if ($row = $consulta->fetch_array()) {
            $foto = $row['Foto'];
        }

        $consulta2 = $conexion->query("SELECT CONCAT(NombresDocente, ' ', ApellidosDocente) AS Docente FROM docentes WHERE idDocente = $codigo");
        if ($row2 = $consulta2->fetch_array()) {
            $docente = $row2['Docente'];
        }
        ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>ITST Docentes</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../imagenes/Logo_ITST.png" type="image/x-icon">
</head>
<body>
<?php include('menu_inicio_docente.php'); ?>
<br><br><br>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="col-md-3"><img src="../" width="80" height="80" class="img-responsive"></div>
            <div class="col-md-6"><img src="../imagenes/Docen.png" class="img-responsive"></div>
            <div class="col-md-3">
                <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
            </div>
        </div>
        <div class="col-lg-12">
            <ol class="breadcrumb">
                <li><a href="../index.php">Inicio</a></li>
                <li class="active">Docentes</li>
            </ol>
        </div>
        <?php include('menu_docente.php'); ?>
        <div class="col-md-9">
            <h3>Docente conectado: <b style="color:green;"><?php echo $docente ?></b></h3>
            <p>En esta sección usted podrá administrar sus alumnos, enviar tareas, entregar material, evaluar, y más.</p>
            <div class="row">
                <!-- Paneles Clásicos -->
                <?php
                $paneles = [
                    ['titulo' => 'Material Didáctico', 'imagen' => '../imagenes/docente1.png', 'enlace' => 'material_didactico.php'],
                    ['titulo' => 'Planificación de Tareas', 'imagen' => '../imagenes/docente2.png', 'enlace' => 'planificacion_tarea.php'],
                    ['titulo' => 'Tareas de Estudiantes', 'imagen' => 'images/tareas.png', 'enlace' => 'ver_tarea_estudiante.php'],
                    ['titulo' => 'Evaluaciones', 'imagen' => '../imagenes/docente3.png', 'enlace' => 'evaluacion_estudiantes.php'],
                    ['titulo' => 'Reportes', 'imagen' => '../imagenes/docente4.png', 'enlace' => 'pantalla_reportes.php'],
                ];
                foreach ($paneles as $panel) {
                    echo '
                    <div class="col-md-4 col-sm-6">
                        <div class="panel panel-default text-center">
                            <div class="panel-heading">
                                <span class="fa-stack fa-5x"><img src="' . $panel['imagen'] . '" class="img-responsive"></span>
                            </div>
                            <div class="panel-body">
                                <h4>' . $panel['titulo'] . '</h4>
                                <a href="' . $panel['enlace'] . '" class="btn btn-primary"><i class="glyphicon glyphicon-download"></i> Entrar</a>
                            </div>
                        </div>
                    </div>';
                }

                
                if ($tienePermisoRiesgos) {
                    echo '
                    <div class="col-md-4 col-sm-6">
                        <div class="panel panel-warning text-center">
                            <div class="panel-heading">
                                <span class="fa-stack fa-5x"><img src="../imagenes/admin.png" class="img-responsive"></span>
                            </div>
                            <div class="panel-body">
                                <h4>Administrar Riesgos Digitales</h4>
                               <a href="admin_riesgos.php" class="btn btn-warning">
                                    <i class="glyphicon glyphicon-globe"></i> Entrar
                               </a>
                            </div>
                        </div>
                    </div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>


<script src="../js/jquery.js"></script>
<script src="../js/bootstrap.min.js"></script>
<?php include('../includes/footer.php'); ?>
</body>
</html>
<?php
    } else {
        echo '<script>alert("No tienes los permisos para acceder a esta página.");</script>';
        echo '<script>window.location="../login.php";</script>';
    }
} else {
    echo '<script>window.location="../login.php";</script>';
}
?>
