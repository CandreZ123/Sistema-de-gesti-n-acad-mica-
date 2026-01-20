<?php
session_start();
include '../admin/conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 2) {
        $user = $_SESSION['NombreUsuario'];
        $codigoDocente = $_SESSION["Codigo"];
        
        // Consulta para obtener la foto del docente
        $consultaD = $conexion->query("SELECT Foto FROM docentes WHERE idDocente = $codigoDocente");
        $foto = '';
        if ($filas = $consultaD->fetch_assoc()) {
            $foto = $filas['Foto'];
        }

        // Consulta para obtener el nombre del docente
        $consultaD2 = $conexion->query("SELECT CONCAT(NombresDocente, ' ', ApellidosDocente) AS Docente FROM docentes WHERE idDocente = $codigoDocente");
        $docente = '';
        if ($filas2 = $consultaD2->fetch_assoc()) {
            $docente = $filas2['Docente'];
        }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>ITST Material Didáctico</title>
    <link rel="shortcut icon" href="../imagenes/favicon.ico" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.js"></script>
    <script src="../js/back-to-top.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="material_didactico/myjava.js"></script>
</head>

<body>
<?php include('menu_inicio_docente.php'); ?>

<br><br><br><br>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="col-md-3"><img src="../" width="80" height="80" class="img-responsive"></div>
            <div class="col-md-6">
                <img src="../imagenes/Docen.png" class="img-responsive">
            </div>
            <div class="col-md-3">
                <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
            </div>
        </div>

        <div class="col-lg-12">
            <ol class="breadcrumb">
                <li><a href="../index.php">Inicio</a></li>
                <li><a href="docentes.php">Docentes</a></li>
                <li class="active">Material Didáctico</li>
            </ol>
        </div>
    </div>

    <?php include('../docentes/menu_docente.php'); ?>

    <div class="col-md-9">
        <div class="containe">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <center><h4><b>Administración de Materiales Didácticos</b></h4></center>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-1"><h4>Buscar:</h4></div>
                        <div class="col-md-5">
                            <input type="text" name="dato" id="bs-prod" class="form-control" placeholder="Escribir la Descripción del Material">
                        </div>
                        <div class="col-md-6">
                            <a href="material_didactico/subirMaterial.php">
                                <button class="btn btn-success"><i class="glyphicon glyphicon-plus"></i> Nuevo Material Didáctico</button>
                            </a>
                        </div>
                    </div>

                    <br><br>

                    <div class="registros" id="agrega-registros"></div>
                    <div class="col-md-12" id="resumen-envios">
                        <div class="alert alert-info">
                            <strong>📚 Materiales Didácticos Enviados por Docente:</strong><br>
                            <?php
                            // CONSULTA CORREGIDA - Agrupando correctamente por material
                            $consultaResumen = "
                                SELECT 
                                    md.Descripcion,
                                    md.Fecha_subida,
                                    md.CodigoMaterial,
                                    g.NombreGrupo,
                                    GROUP_CONCAT(DISTINCT a.NombreAsignatura SEPARATOR ', ') AS Asignaturas
                                FROM material_didactico md
                                JOIN grupos g ON md.idNumeroAsignacion = g.idGrupo
                                LEFT JOIN asignaciones asig ON g.idGrupo = asig.idGrupo AND asig.idDocente = md.idDocente
                                LEFT JOIN asignaturas a ON asig.idAsignatura = a.idAsignatura
                                WHERE md.idDocente = $codigoDocente
                                GROUP BY md.CodigoMaterial, g.NombreGrupo
                                ORDER BY md.Fecha_subida DESC
                            ";

                            $resultadoResumen = $conexion->query($consultaResumen);
                            $totalGeneral = 0;

                            if ($resultadoResumen && $resultadoResumen->num_rows > 0) {
                                while ($fila = $resultadoResumen->fetch_assoc()) {
                                    echo "✔️ <strong>Grupo " . htmlspecialchars($fila['NombreGrupo']) . "</strong>";
                                    
                                    if (!empty($fila['Asignaturas'])) {
                                        echo " (" . htmlspecialchars($fila['Asignaturas']) . ")";
                                    }
                                    
                                    echo ":<br>";
                                    echo "&nbsp;&nbsp;&nbsp;▪️ " . htmlspecialchars($fila['Descripcion']) . 
                                        " (" . date('d/m/Y', strtotime($fila['Fecha_subida'])) . ")<br><br>";
                                    $totalGeneral++;
                                }
                                echo "✅ <strong>Total: $totalGeneral material(es) enviados</strong>";
                            } else {
                                echo "No has enviado materiales didácticos aún.";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-md-6" style="text-align: left;">
                        <center><ul class="pagination" id="pagination"></ul></center>
                    </div>

                    <div class="col-md-6">
                        <center>
                        <h4 style="font-weight: bold;">
                            <?php
                            $resultado = $conexion->query("SELECT * FROM material_didactico WHERE idDocente = $codigoDocente");
                            $numeroRegistros = $resultado ? $resultado->num_rows : 0;
                            echo "Registros Totales: $numeroRegistros";
                            ?>
                        </h4>
                        </center>
                    </div>

                </div> <!-- Fin Panel Body -->
            </div> <!-- Fin Panel -->
        </div>
    </div>
</div>
<hr>
<?php include('../includes/footer.php'); ?>
</body>
</html>

<?php
    } else {
        echo '<script> 
            swal({
                title: "Acceso denegado",
                text: "No tienes los permisos para acceder a esta página",
                icon: "error"
            }).then(() => {
                window.location="../login.php";
            });
        </script>';
    }
} else {
    echo '<script> window.location="../login.php"; </script>';
}
?>