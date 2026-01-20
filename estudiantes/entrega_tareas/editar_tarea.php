<?php
include('../../admin/conexion.php');
session_start();

if (isset($_SESSION['NombreUsuario']) && $_SESSION["NivelUsuario"] == 3) {
    $user = $_SESSION['NombreUsuario'];
    $codigo = $_SESSION["Codigo"];

    // Consultas adicionales
	$foto = '';
    $consultaD = $conexion->query("SELECT Foto FROM estudiantes WHERE idEstudiante = $codigo");
    if ($fila = $consultaD->fetch_assoc()) {
        $foto = $fila['Foto'];
    }


if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID de tarea no proporcionado.");
}

$id = $_GET['id'];
$sql = "SELECT * FROM entrega_tareas WHERE idEntregaTareas = $id";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado || mysqli_num_rows($resultado) == 0) {
    die("No se encontró la tarea.");
}

$datos = mysqli_fetch_assoc($resultado);
$descripcion = $datos['Descripcion'];
$codigoDocente = $datos['CodigoTareaDocente'];
$codigoEnvio = $datos['CodigoEnvioTarea'];
$archivo = isset($datos['archivo']) ? $datos['archivo'] : '';  // Usamos 'archivo' en minúscula

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nuevaDescripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
    $nuevoArchivo = '';

    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
        // Definir la ruta absoluta del directorio donde se almacenarán los archivos
        $nombreArchivo = basename($_FILES['archivo']['name']);
        $rutaDestino = "C:/xampp/htdocs/Proyecto SIAD/estudiantes/entrega_tareas/pdf/archivos/" . $nombreArchivo;

        // Verifica si el archivo ya existe, si es así, renómbralo
        $contador = 1;
        while (file_exists($rutaDestino)) {
            $nombreArchivo = pathinfo($nombreArchivo, PATHINFO_FILENAME) . "_$contador." . pathinfo($nombreArchivo, PATHINFO_EXTENSION);
            $rutaDestino = "C:/xampp/htdocs/Proyecto SIAD/estudiantes/entrega_tareas/pdf/archivos/" . $nombreArchivo;
            $contador++;
        }

        // Mueve el archivo subido a la ruta destino
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $rutaDestino)) {
            $nuevoArchivo = $nombreArchivo;
        } else {
            echo "Error al subir el archivo.";
        }
    }

    // Actualizar la base de datos con la nueva descripción y el archivo
    $sqlUpdate = "UPDATE entrega_tareas SET 
                    Descripcion = '$nuevaDescripcion'" . 
                    ($nuevoArchivo ? ", archivo = '$nuevoArchivo'" : "") . 
                 " WHERE idEntregaTareas = $id";

    if (mysqli_query($conexion, $sqlUpdate)) {
        echo "<script>alert('Tarea actualizada correctamente.'); window.location.href='../entrega_tarea.php';</script>";
    } else {
        echo "Error al actualizar: " . mysqli_error($conexion);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>ITST Editar Tarea</title>
    <link rel="shortcut icon" href="../../imagenes/favicon.ico" type="image/x-icon">
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link href="../../css/estilo.css" rel="stylesheet">
    <script src="../../js/jquery-1.10.2.js"></script>
    
</head>
<body>

<?php include '../menu_inicio_estudiante.php'; ?>

<div class="container">
<br><br><br><br><br><br>

<div class="row">
    <div class="col-lg-12">
        <div class="col-md-3"><img src="../../" width="80" height="80" class="img-responsive"></div>
        <div class="col-md-6"><img src="../../imagenes/banerEst.png" class="img-responsive"></div>
        <br>
        <div class="col-md-3">
		<img class="img-responsive img-circle" src="<?php echo '../'.$foto; ?>" width="50px" height="40px">
            <h5><i class="fa fa-circle fa-stack-1x fa-inverse" style="color:green;"></i><b> Online: </b><?php echo $user; ?></h5>
        </div>
    </div>
    <div class="col-lg-12">
        <ol class="breadcrumb">
            <li><a href="../../index.php">Inicio</a></li>
            <li><a href="../estudiantes.php">Estudiantes</a></li>
            <li><a href="../entrega_tarea.php">Entrega Tareas</a></li>
            <li class="active">Editar Tarea</li>
        </ol>
    </div>
</div>

<div class="row">
    <?php include '../../estudiantes/menu_estudiante.php'; ?>
        
    <div class="col-md-9">
            <div class="panel panel-primary">
             <div class="panel-heading text-center" style="padding: 10px 15px;">
            <h4 class="panel-title" style="margin: 0; color: white;"><b>Editar Tarea</b></h4>
        </div>

        <div class="panel-body">
            <form method="POST" enctype="multipart/form-data" class="form-horizontal" style="max-width: 400px; margin: 0 auto;">
                <div class="form-group">
                    <label>Descripción:</label>
                    <input type="text" class="form-control" name="descripcion" value="<?php echo htmlspecialchars($descripcion); ?>" required>
                </div>

                <div class="form-group">
                    <label>Código Tarea Docente:</label>
                    <input type="text" class="form-control" value="<?php echo $codigoDocente; ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Código Envío Tarea:</label>
                    <input type="text" class="form-control" value="<?php echo $codigoEnvio; ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Archivo actual:</label><br>
                    <?php
                    $rutaArchivo = "C:/xampp/htdocs/Proyecto SIAD/estudiantes/entrega_tareas/pdf/archivos/" . $archivo;
                    if (!empty($archivo) && file_exists($rutaArchivo)) {
                        echo "<span>$archivo</span>";
                    } else {
                        echo "No hay archivo";
                    }
                    ?>
                </div>

                <div class="form-group">
                    <label>Nuevo archivo:</label>
                    <input type="file" class="form-control" name="archivo">
                </div>

                <div class="form-group text-center">
                    <button type="submit" name="editar" class="btn btn-success">Actualizar</button>
                    <a href="../entrega_tarea.php" class="btn btn-primary">Volver al Listado</a>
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