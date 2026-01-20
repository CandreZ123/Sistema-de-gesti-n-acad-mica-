<?php
session_start();
include '../../admin/conexion.php';

if (isset($_SESSION['NombreUsuario']) && $_SESSION["NivelUsuario"] == 2) {
    $user = $_SESSION['NombreUsuario'];
    $codigo = $_SESSION["Codigo"];

	// Consultas adicionales
	$foto = '';
    $consultaD = $conexion->query("SELECT Foto FROM docentes WHERE idDocente = $codigo");
    if ($fila = $consultaD->fetch_assoc()) {
        $foto = $fila['Foto'];
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editar'])) {
        $idPlanificacion = intval($_POST['idPlanificacion']);
        $idAsignatura = intval($_POST['idAsignatura']);
        $unidad = htmlspecialchars($_POST['unidad']);
        $descripcionUnidad = htmlspecialchars($_POST['descripcionUnidad']);
        $tarea = htmlspecialchars($_POST['tarea']);
        $descripcionTarea = htmlspecialchars($_POST['descripcionTarea']);
        $fechaPublicacion = htmlspecialchars($_POST['FechaPublicacion']);
        $codigoTarea = htmlspecialchars($_POST['CodigoTarea']);
        $fechaPresentacion = htmlspecialchars($_POST['FechaPresentacion']);

        
        // Recuperar nombre de archivo anterior en caso de no subir nuevo archivo
        $archivo = isset($_POST['archivo_actual']) ? htmlspecialchars($_POST['archivo_actual']) : '';

        // Si el usuario sube un nuevo archivo
        if (!empty($_FILES['archivo']['name'])) {
            $archivo = basename($_FILES['archivo']['name']);
            $archivoTemp = $_FILES['archivo']['tmp_name'];
            $ruta = "C:/xampp/htdocs/Proyecto SIAD/docentes/entrega_tareas_estudiantes/pdf/archivos/" . $archivo;
            move_uploaded_file($archivoTemp, $ruta);
			
        }

        // *** CORREGIDO ***
        // Eliminamos campos no enviados (idDocente, idNumeroAsignacion)
        $update = $conexion->query("UPDATE planificacion_tareas 
            SET idAsignatura = $idAsignatura, unidad = '$unidad', descripcionUnidad = '$descripcionUnidad', 
                tarea = '$tarea', descripcionTarea = '$descripcionTarea', FechaPublicacion = '$fechaPublicacion', 
                CodigoTarea = '$codigoTarea', FechaPresentacion = '$fechaPresentacion', archivo = '$archivo' 
            WHERE idPlanificacion = $idPlanificacion");

            if ($update) {
                header("Location: ../../docentes/planificacion_tarea.php?editado=1");
                exit;
            } else {
                header("Location: ../../docentes/planificacion_tarea.php?error=1");
                exit;
            }

    }  

    // Obtener los datos de la planificación
    $planificacion = [
        'idPlanificacion' => '', 'idAsignatura' => '', 'unidad' => '', 'descripcionUnidad' => '', 'tarea' => '',
        'descripcionTarea' => '', 'FechaPublicacion' => '', 'CodigoTarea' => '', 'FechaPresentacion' => '',
        'CodigoTarea' => '', 'archivo' => '', 'NombreAsignatura' => ''
    ];

    if (isset($_GET['id'])) {
        $idPlanificacion = intval($_GET['id']);
        $resultado = $conexion->query("SELECT p.*, a.NombreAsignatura
            FROM planificacion_tareas p
            JOIN asignaturas a ON p.idAsignatura = a.idAsignatura
            WHERE p.idPlanificacion = $idPlanificacion");

        if ($resultado && $resultado->num_rows > 0) {
            $planificacion = $resultado->fetch_assoc();
        } else {
            echo "<script>alert('No se encontraron datos para esta planificación.'); window.location='planificacion_tarea.php';</script>";
            exit;
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar Planificación de Tareas</title>
    <link rel="shortcut icon" href="../../imagenes/favicon.ico" type="image/x-icon">
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <script src="../js/jquery-1.10.2.js"></script>
</head>
<body>

<?php include '../menu_inicio_docente.php'; ?>

<div class="container">
<br><br><br><br><br><br>

<div class="row">
    <div class="col-lg-12">
        <div class="col-md-3"><img src="../../" width="80" height="80" class="img-responsive"></div>
        <div class="col-md-6"><img src="../../imagenes/banerDoc.png" class="img-responsive"></div>
        <div class="col-md-3">
		<img class="img-responsive img-circle" src="<?php echo '../'.$foto; ?>" width="40px" height="10px">
            <h5><i class="fa fa-circle fa-stack-1x fa-inverse" style="color:green;"></i><b> Online: </b><?php echo $user; ?></h5>
        </div>
    </div>
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li><a href="../../index.php">Inicio</a></li>
            <li><a href="../docentes.php">Docentes</a></li>
            <li><a href="../material_didactico.php">Planificación Tareas</a></li>
            <li class="active">Editar Planificación</li>
        </ol>
    </div>
</div>

<div class="row">
    <?php include '../../docentes/menu_docente.php'; ?>
    <div class="col-md-9">
        <div class="panel panel-primary">
            <h2 class="text-center">Editar Planificación de Tareas</h2>
            <br>

            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                <input type="hidden" name="idPlanificacion" value="<?php echo htmlspecialchars($planificacion['idPlanificacion']); ?>">
                <input type="hidden" name="archivo_actual" value="<?php echo htmlspecialchars($planificacion['archivo']); ?>"> <!-- *** CORREGIDO *** -->

                <div class="form-group">
                    <label class="col-md-3 control-label">Asignatura:</label>
                    <div class="col-md-5">
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($planificacion['NombreAsignatura']); ?>" readonly>
                        <input type="hidden" name="idAsignatura" value="<?php echo htmlspecialchars($planificacion['idAsignatura']); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-3 control-label">Unidad:</label>
                    <div class="col-md-5">
                        <input type="text" name="unidad" class="form-control" value="<?php echo htmlspecialchars($planificacion['unidad']); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-3 control-label">Descripción de la Unidad:</label>
                    <div class="col-md-5">
                        <input type="text" name="descripcionUnidad" class="form-control" value="<?php echo htmlspecialchars($planificacion['descripcionUnidad']); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-3 control-label">Tarea:</label>
                    <div class="col-md-5">
                        <input type="text" name="tarea" class="form-control" value="<?php echo htmlspecialchars($planificacion['tarea']); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-3 control-label">Descripción de la Tarea:</label>
                    <div class="col-md-5">
                        <input type="text" name="descripcionTarea" class="form-control" value="<?php echo htmlspecialchars($planificacion['descripcionTarea']); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-3 control-label">Fecha de Publicación:</label>
                    <div class="col-md-5">
                        <input type="date" name="FechaPublicacion" class="form-control" value="<?php echo htmlspecialchars($planificacion['FechaPublicacion']); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-3 control-label">Código de Tarea:</label>
                    <div class="col-md-5">
                        <input type="text" name="CodigoTarea" class="form-control" value="<?php echo htmlspecialchars($planificacion['CodigoTarea']); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-3 control-label">Fecha de Presentación:</label>
                    <div class="col-md-5">
                        <input type="date" name="FechaPresentacion" class="form-control" value="<?php echo htmlspecialchars($planificacion['FechaPresentacion']); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-3 control-label">Archivo:</label>
                    <div class="col-md-5">
                        <input type="file" name="archivo" class="form-control">
                        <div class="file-box">
                            <small>Archivo actual: <?php echo htmlspecialchars($planificacion['archivo']); ?></small>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" name="editar" class="btn btn-success">Actualizar</button>
                    <a href="../planificacion_tarea.php" class="btn btn-primary">Volver al Listado</a>
                </div>
				<br>
            </form>

        </div>
    </div>
</div>
</div>
</body>
</html>

<?php
} else {
    echo '<script>alert("No tienes permiso para acceder."); window.location="../../login.php";</script>';
}
?>
v