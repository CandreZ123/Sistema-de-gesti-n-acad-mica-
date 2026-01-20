<?php
include('../../admin/conexion.php');
session_start();

if (isset($_SESSION['NombreUsuario']) && $_SESSION["NivelUsuario"] == 2) {
    $user = $_SESSION['NombreUsuario'];
    $codigo = $_SESSION["Codigo"];

	// Consultas adicionales
	$foto = '';
    $consultaD = $conexion->query("SELECT Foto FROM docentes WHERE idDocente = $codigo");
    if ($fila = $consultaD->fetch_assoc()) {
        $foto = $fila['Foto'];
    }

    $codigo = $_SESSION["Codigo"]; // idDocente
    $id = $_GET['id'] ?? null;
    
if (isset($_POST['pro']) && $_POST['pro'] == 'Edicion') {
    // Obtener los datos del formulario
    $idRegistro = $_POST['id-registro'];
    $observaciones = $_POST['observaciones'];
    $estudiante = $_POST['estudiante'];
    $asignatura = $_POST['asignatura'];
    $unidad = $_POST['unidad'];
    $tarea = $_POST['tarea'];
    $puntaje = $_POST['puntaje'];

    // Actualizar los datos en la base de datos
    $query = "UPDATE evaluaciones SET 
        observaciones = '$observaciones',
        estudiante_id = '$estudiante',
        asignatura_id = '$asignatura',
        unidad = '$unidad',
        tarea = '$tarea',
        puntaje = '$puntaje'
        WHERE id = '$idRegistro'";

		

    if (mysqli_query($conexion, $query)) {
        // Redirigir a la página de evaluaciones
        echo "<script>alert('Tarea actualizada correctamente.');window.location.href= 'http://localhost/Proyecto%20SIAD/docentes/evaluacion_estudiantes.php'</script>";
        exit();  // Importante para evitar que el script continúe ejecutándose
    } else {
        echo "Error al actualizar los datos: " . mysqli_error($conexion);
    }
}

if ($id) {
    // Consulta para obtener los datos de la evaluación
    $query = mysqli_query($conexion, "
        SELECT evaluaciones.id, evaluaciones.observaciones, evaluaciones.estudiante_id, 
               evaluaciones.asignatura_id, evaluaciones.unidad, evaluaciones.tarea, 
               evaluaciones.puntaje, evaluaciones.idDocente, evaluaciones.FechaEvaluacion, 
               CONCAT(estudiantes.NombresEstudiante, ' ', estudiantes.ApellidosEstudiante) AS Estudiante,
               asignaturas.NombreAsignatura AS Asignatura
        FROM evaluaciones
        INNER JOIN estudiantes ON evaluaciones.estudiante_id = estudiantes.idEstudiante
        INNER JOIN asignaturas ON evaluaciones.asignatura_id = asignaturas.idAsignatura
        WHERE evaluaciones.id = '$id'
    ");

    if (!$query) {
        echo "Error en la consulta: " . mysqli_error($conexion);
        exit;
    }

    $data = mysqli_fetch_assoc($query);
    if (!$data) {
        echo "No se encontró la evaluación con el ID especificado.";
        exit;
    }

    $estudiante = mysqli_query($conexion, "SELECT idEstudiante, CONCAT(NombresEstudiante, ' ', ApellidosEstudiante) AS nombre FROM estudiantes");
    $asignatura = mysqli_query($conexion, "SELECT idAsignatura, NombreAsignatura FROM asignaturas");
}


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ITST Editar Evaluación del Estudiante</title>
    <link rel="shortcut icon" href="../../imagenes/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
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
            <li><a href="../material_didactico.php">Evaluación de Estudiantes</a></li>
            <li class="active">Editar Evaluación</li>
        </ol>
    </div>
</div>

<div class="row">
    <?php include '../../docentes/menu_docente.php'; ?>
    <div class="col-md-9">
<div class="panel panel-primary">
    <h2 class="text-center">Editar Evaluación del Estudiante</h2>
    <br>
    
    <form class="form-horizontal" method="POST" action="">
        <input type="hidden" name="pro" value="Edicion">
        <input type="hidden" name="id-registro" value="<?= isset($data['id']) ? $data['id'] : '' ?>">

        <!-- Observaciones -->
        <div class="form-group">
            <label class="col-md-4 control-label">Observaciones:</label>
            <div class="col-md-8">
                <textarea class="form-control" name="observaciones" required maxlength="100"><?= isset($data['observaciones']) ? htmlspecialchars($data['observaciones']) : '' ?></textarea>
            </div>
        </div>

        <!-- Estudiantes -->
        <div class="form-group">
            <label class="col-md-4 control-label">Estudiantes:</label>
            <div class="col-md-8">
                <select class="form-control" name="estudiante">
                    <?php while($fila = mysqli_fetch_assoc($estudiante)) { ?>
                        <option value="<?= $fila['idEstudiante'] ?>" <?= isset($data['estudiante_id']) && $data['estudiante_id'] == $fila['idEstudiante'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($fila['nombre']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <!-- Asignatura -->
        <div class="form-group">
            <label class="col-md-4 control-label">Asignatura:</label>
            <div class="col-md-8">
                <select class="form-control" name="asignatura">
                    <?php while($fila = mysqli_fetch_assoc($asignatura)) { ?>
                        <option value="<?= $fila['idAsignatura'] ?>" <?= isset($data['asignatura_id']) && $data['asignatura_id'] == $fila['idAsignatura'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($fila['NombreAsignatura']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <!-- Unidad -->
        <div class="form-group">
            <label class="col-md-4 control-label">Unidad:</label>
            <div class="col-md-8">
                <select class="form-control" name="unidad">
                    <?php 
                    $unidades = ["Unidad I", "Unidad II", "Unidad III", "Unidad IV", "Unidad V", "Unidad VI"];
                    foreach ($unidades as $unidad) {
                        $selected = (isset($data['unidad']) && $data['unidad'] == $unidad) ? "selected" : "";
                        echo "<option value='$unidad' $selected>$unidad</option>";
                    }
                    ?>
                </select>
            </div>
        </div>

        <!-- Tarea -->
        <div class="form-group">
            <label class="col-md-4 control-label">Tarea:</label>
            <div class="col-md-8">
                <input type="text" class="form-control" name="tarea" value="<?= isset($data['tarea']) ? htmlspecialchars($data['tarea']) : '' ?>" required maxlength="50">
            </div>
        </div>

        <!-- Puntaje -->
        <div class="form-group">
            <label class="col-md-4 control-label">Puntaje:</label>
            <div class="col-md-8">
                <input type="number" class="form-control" name="puntaje"
       value="<?= isset($data['puntaje']) ? htmlspecialchars($data['puntaje']) : '' ?>"
       required step="0.01" min="0" max="100">
            </div>
        </div>

        <!-- Botón Guardar Cambios -->
        <div class="form-group">
            <div class="col-md-offset-4 col-md-8">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="../evaluacion_estudiantes.php" class="btn btn-primary">Volver al Listado</a>
            </div>
        </div>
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
