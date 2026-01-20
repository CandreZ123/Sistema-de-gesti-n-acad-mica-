<?php
include_once '../../admin/conexion.php';
include_once 'funciones.php';
session_start();

// 1. Validación de sesión y permisos
if (!isset($_SESSION['NombreUsuario']) || $_SESSION["NivelUsuario"] != 3) {
    header("Location: ../../login.php");
    exit();
}

$codigoEstudiante = $_SESSION["Codigo"];

// 2. Función para mostrar errores
function mostrarError($mensaje, $redireccion = "../subirTarea.php") {
    echo '<script> 
          alert("'.addslashes($mensaje).'"); 
          window.location="'.$redireccion.'"; 
          </script>';
    exit();
}

// 3. Validar botón
if (!isset($_POST['subir'])) {
    mostrarError("Acceso no autorizado al script");
}

// 4. Validar campos requeridos
$requiredFields = ['descripcion', 'docente', 'asignatura', 'tarea'];
foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        mostrarError("El campo '$field' es obligatorio");
    }
}

$descripcion = mysqli_real_escape_string($conexion, $_POST['descripcion']);
$idDocente = intval($_POST['docente']);
$idAsignatura = intval($_POST['asignatura']);
$idPlanificacion = intval($_POST['tarea']);

// 5. Verificar si la tarea está vigente
$sqlPlan = "SELECT CodigoTarea, FechaPresentacion FROM planificacion_tareas 
            WHERE idPlanificacion = $idPlanificacion AND idDocente = $idDocente AND idAsignatura = $idAsignatura";

$resPlan = mysqli_query($conexion, $sqlPlan);
if (!$resPlan || mysqli_num_rows($resPlan) == 0) {
    mostrarError("Tarea no válida o no asignada");
}

$dataPlan = mysqli_fetch_assoc($resPlan);
$fechaVencimiento = $dataPlan['FechaPresentacion'];
$codigoTareaDocente = $dataPlan['CodigoTarea'];

// 🔒 Verificar si ya se envió esta tarea
$verificarEntrega = mysqli_query($conexion, "
    SELECT 1 FROM entrega_tareas 
    WHERE idEstudiante = $codigoEstudiante 
      AND idPlanificacion = $idPlanificacion
    LIMIT 1
");

if (mysqli_num_rows($verificarEntrega) > 0) {
    mostrarError("Ya has enviado esta tarea. No puedes enviarla nuevamente.");
}

if (strtotime($fechaVencimiento) < strtotime(date('Y-m-d'))) {
    mostrarError("La tarea ya está vencida. No puedes enviarla.");
}

// 6. Procesamiento del archivo
if (!isset($_FILES['archivo'])) {
    mostrarError("Debes adjuntar un archivo");
}

$nombreArchivo = $_FILES['archivo']['name'];
$tmpArchivo = $_FILES['archivo']['tmp_name'];
$tamanioArchivo = $_FILES['archivo']['size'];

$extensionesPermitidas = ['pdf', 'doc', 'docx', 'zip', 'rar'];
$extension = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

if (!in_array($extension, $extensionesPermitidas)) {
    mostrarError("Solo se permiten archivos PDF, Word o comprimidos (ZIP/RAR)");
}
if ($tamanioArchivo > 5 * 1024 * 1024) {
    mostrarError("El archivo no debe exceder los 5MB");
}

// Crear nombre único
$nombreUnico = $codigoEstudiante . '_' . time() . '_' . limpiar_acentos($nombreArchivo);
$destino = "pdf/archivos/" . $nombreUnico;
if (!file_exists('pdf/archivos')) {
    mkdir('pdf/archivos', 0777, true);
}
if (!move_uploaded_file($tmpArchivo, $destino)) {
    mostrarError("Error al subir el archivo");
}

// 7. Insertar entrega
$codigoEnvioTarea = mt_rand(100000, 999999);

mysqli_begin_transaction($conexion);
try {
    $sqlInsert = "INSERT INTO entrega_tareas (
        CodigoTareaDocente, idEstudiante, idAsignatura, idDocente, 
        Descripcion, CodigoEnvioTarea, Archivo, fecha_entrega, idPlanificacion
    ) VALUES (
        '$codigoTareaDocente', $codigoEstudiante, $idAsignatura, $idDocente, 
        '$descripcion', '$codigoEnvioTarea', '$nombreUnico', NOW(), $idPlanificacion
    )";

    if (!mysqli_query($conexion, $sqlInsert)) {
        throw new Exception(mysqli_error($conexion));
    }

    mysqli_commit($conexion);
    echo '<script> 
          alert("Tarea enviada correctamente. Código: '.$codigoEnvioTarea.'"); 
          window.location="../entrega_tarea.php"; 
          </script>';
} catch (Exception $e) {
    mysqli_rollback($conexion);
    if (file_exists($destino)) {
        unlink($destino);
    }
    mostrarError("Error al guardar la entrega: " . $e->getMessage());
}
?>
