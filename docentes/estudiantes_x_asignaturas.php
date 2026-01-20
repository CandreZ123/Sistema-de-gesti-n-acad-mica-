<?php
session_start();
include '../admin/conexion.php';

if (!isset($_POST['subir'])) {
    $asig = 0;
}

if(isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 2) {
        $user = $_SESSION['NombreUsuario'];
        $codigo = $_SESSION["Codigo"];

         $consulta=mysqli_query($conexion,"select Foto from docentes where idDocente = $codigo");                  
                while($filas=mysqli_fetch_array($consulta)){
                         $foto=$filas['Foto'];                           
                 }

                 $consulta2 = mysqli_query($conexion,"select concat (NombresDocente, ' ', ApellidosDocente) as Docente from docentes where idDocente = $codigo"); 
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
    <title>ITST Estudiantes por asignaturas</title>
    <link rel="shortcut icon" href="../imagenes/favicon.ico" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.js"></script>
    <script src="../js/back-to-top.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="../alertas/sweetalert.css">
    <script src="../alertas/sweetalert.min.js"></script>
</head>
<body>
    <?php include('menu_inicio_docente.php'); ?>
    <br><br><br><br>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-md-3"><img src="../imagenes/" width="80" height="80" class="img-responsive"></div>
                <div class="col-md-6">         
                    <img src="../imagenes/Docen.png" class="img-responsive">
                </div>
                <div class="col-md-3">
                    <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                    <h5><i class="fa fa-circle fa-stack-1x fa-inverse" style="color:green; text-align: left; "></i><b> &nbsp; Online:</b> <?php echo $docente ?></h5>
                </div> 
            </div>
            <div class="col-lg-12">
                <ol class="breadcrumb">
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="docentes.php">Docentes</a></li>
                    <li><a href="pantalla_reportes.php">Reportes</a></li>
                    <li class="active">Estudiantes por Asignaturas</a></li>
                </ol>
            </div>
        </div> 

        <div class="row">
            <?php include('menu_docente.php'); ?>

            <div class="col-md-9">
                <div class="containe">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <center><h4><b>Reporte de Estudiantes por Asignaturas</b></h4></center>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div style="margin: 10px;">
                                    <form id="formulario" class="form-group" action="" method="post">
                                        <div class="modal-body">
                                            <input type="text" class="form-control" required readonly id="id-registro" name="id-registro" readonly="readonly" style="visibility:hidden; height:5px;"/>

                                            <div class="form-group">
                                                <label for="carrera" class="col-md-3 control-label">Seleccionar Asignatura:</label>
                                                <div class="col-md-9">
                                                    <select class="form-control" id="asignatura" name="asignatura">
                                                       <option>---- Seleccione una Asignatura -----</option>
                                                            <?php 
                                                            $consulta2 = "SELECT asignaturas.idAsignatura AS id, 
                                                                                asignaturas.NombreAsignatura AS asignatura,
                                                                                grupos.NumeroGrupo AS grupo,
                                                                                grupos.idGrupo AS idGrupo
                                                                        FROM asignaciones 
                                                                        INNER JOIN asignaturas ON asignaciones.idAsignatura = asignaturas.idAsignatura
                                                                        INNER JOIN grupos ON asignaciones.idGrupo = grupos.idGrupo
                                                                        WHERE idDocente = $codigo AND asignaciones.Estado = 1";

                                                            $asignatura = mysqli_query($conexion, $consulta2);

                                                            while ($fila = mysqli_fetch_array($asignatura)) {
                                                                // Combina idAsignatura e idGrupo en el value para evitar duplicados
                                                                echo "<option value='" . $fila['id'] . "-" . $fila['idGrupo'] . "'>" . $fila['asignatura'] . " - Grupo " . $fila['grupo'] . "</option>";
                                                            }
                                                            ?>

                                                    </select>
                                                </div>
                                            </div>
                                            <br><br>
                                            <center><input type="submit" value="Buscar Estudiantes" name="subir" class="btn btn-success" id="reg"/></center>         
                                        </div>         
                                    </form>       
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <center><h4><b>Listado de Estudiantes</b></h4></center>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div style="margin: 10px;">
                                    <table class="table table-striped table-condensed table-hover table-responsive">
                                        <tr>
                                            <th>Asignatura</th>
                                            <th>Grupo</th>
                                            <th>Estudiantes</th>
                                            <th>Fecha de Inscripción</th>
                                            <th>Comentarios</th>
                                        </tr>
                                       <?php
                                        if (!isset($_POST['asignatura'])){
                                            echo "<tr><td colspan='5'>No existen Estudiantes que Mostrar</td></tr>";
                                        } else {
                                            list($idAsignatura, $idGrupo) = explode('-', $_POST['asignatura']);

                                            $consulta = mysqli_query($conexion,"
                                                SELECT 
                                                    asignaturas.NombreAsignatura AS Asignatura,
                                                    grupos.NumeroGrupo AS Grupo,
                                                    CONCAT(estudiantes.NombresEstudiante,' ',estudiantes.ApellidosEstudiante) AS Estudiante, 
                                                    inscripciones_asignaturas.fechaInscripcion AS Fecha, 
                                                    inscripciones_asignaturas.observaciones AS Observaciones
                                                FROM inscripciones_asignaturas 
                                                INNER JOIN estudiantes ON inscripciones_asignaturas.idEstudiante = estudiantes.idEstudiante
                                                INNER JOIN asignaturas ON inscripciones_asignaturas.idAsignatura = asignaturas.idAsignatura
                                                INNER JOIN grupos ON inscripciones_asignaturas.idGrupo = grupos.idGrupo
                                                WHERE inscripciones_asignaturas.idAsignatura = '$idAsignatura'
                                                AND inscripciones_asignaturas.idGrupo = '$idGrupo'
                                                ORDER BY estudiantes.ApellidosEstudiante ASC
                                            ");

                                            $sql = mysqli_num_rows($consulta);
                                            $current_group = null;

                                            while($filas = mysqli_fetch_array($consulta)){
                                                if($current_group != $filas['Grupo']){
                                                    echo '<tr class="info"><td colspan="5"><strong>Grupo '.$filas['Grupo'].'</strong></td></tr>';
                                                    $current_group = $filas['Grupo'];
                                                }
                                                echo '<tr>
                                                    <td>'.$filas['Asignatura'].'</td>
                                                    <td>'.$filas['Grupo'].'</td>
                                                    <td>'.$filas['Estudiante'].'</td>
                                                    <td>'.$filas['Fecha'].'</td>
                                                    <td>'.$filas['Observaciones'].'</td>
                                                </tr>';
                                            }

                                            if ($sql == 0) {
                                                echo "<tr><td colspan='5'><strong>No hay estudiantes inscritos en esta asignatura y grupo.</strong></td></tr>";
                                            }

                                            // Para usar en el botón PDF
                                            $asig = $idAsignatura . "-" . $idGrupo;
                                        }
                                        ?>

                                    </table>
                                    <?php
                                    if(isset($_POST['asignatura'])){
                                        echo '<a href="Reporte_Estudiantes_X_Asignaturas.php?id='.$asig.'" target="_blank"> 
                                                <button class="btn btn-warning" style="float: left;">
                                                    <i class="fa fa-arrow-left"></i> Exportar Listado a PDF
                                                </button> 
                                              </a>';
                                    }
                                    ?>
                                    <center><h4 style="color:green;">Estudiantes Encontrados: <?php echo isset($sql) ? $sql : '0' ?></h4></center>
                                </div>                         
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
    </div>
    <?php include('../includes/footer.php'); ?>
</body>
</html>
<?php
    } else {
        echo '<script> alert("No Tienes los permisos para acceder a esta pagina.");</script>';
        echo '<script> window.location="../../login.php"; </script>';
    }
} else {
    echo '<script> window.location="../../login.php"; </script>';
}
?>