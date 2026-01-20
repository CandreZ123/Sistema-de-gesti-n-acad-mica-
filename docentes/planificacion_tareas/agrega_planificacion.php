<?php
include('../../admin/conexion.php');
session_start();

date_default_timezone_set('America/Bogota');


if (!isset($_SESSION["Codigo"])) {
    header("HTTP/1.1 401 Unauthorized");
    exit();
}

$codigo = $_SESSION["Codigo"];

// Recibir variables del formulario
// Recibir variables del formulario
$id = $_POST['id-registro'] ?? null;
$proceso = $_POST['pro'] ?? null;
$numero = $_POST['numero'] ?? null;
$asignatura = $_POST['asignatura'] ?? null;
$unidad = $_POST['unidad'] ?? null;
$descripcionU = $_POST['descripcionU'] ?? null;
$tarea = $_POST['tarea'] ?? null;
$descripcionT = $_POST['descripcionT'] ?? null;
$fechaPre = $_POST['fecha'] ?? null; //  Fecha de entrega (del formulario)
$CodigoTarea = $_POST['codigo'] ?? null;

//  Fecha de publicación generada automáticamente al momento de guardar
$fechaPu = date("Y-m-d H:i:s");

//  Asegurar formato completo para fecha de entrega
if ($fechaPre) {
    $fechaPre = date('Y-m-d H:i:s', strtotime($fechaPre));
}

// Validaciones básicas
if (empty($numero) || empty($asignatura) || empty($unidad) || empty($tarea) || empty($fechaPu)) {
    header("HTTP/1.1 400 Bad Request");
    exit();
}

// Verificar número de asignación
$verificarNumero = $conexion->prepare("SELECT idNumeroAsignacion FROM numeros_asignaciones WHERE idNumeroAsignacion = ? AND IdDocente = ?");
$verificarNumero->bind_param("ii", $numero, $codigo);
$verificarNumero->execute();
$verificarNumero->store_result();

if ($verificarNumero->num_rows === 0) {
    header("HTTP/1.1 400 Bad Request");
    exit();
}

// Manejo de archivos
$archivoRutaBD = null;
$directorio = "../../docentes/entrega_tareas_estudiantes/pdf/archivos/";

if (!empty($_FILES['archivo']['name'])) {
    $permitidos = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    $tipoArchivo = $_FILES['archivo']['type'];
    
    if (!in_array($tipoArchivo, $permitidos)) {
        header("HTTP/1.1 400 Bad Request");
        exit();
    }

    if (!is_dir($directorio)) {
        mkdir($directorio, 0777, true);
    }

    $archivoNombre = time() . "_" . basename($_FILES['archivo']['name']);
    $archivoRuta = $directorio . $archivoNombre;

    if (move_uploaded_file($_FILES['archivo']['tmp_name'], $archivoRuta)) {
        $archivoRutaBD = "docentes/entrega_tareas_estudiantes/pdf/archivos/" . $archivoNombre;
    }
}

// Iniciar transacción
$conexion->begin_transaction();

try {
    if ($proceso === 'Registro') {
        $sql = "INSERT INTO planificacion_tareas 
        (idDocente, idNumeroAsignacion, idAsignatura, Unidad, DescripcionUnidad, 
         Tarea, DescripcionTarea, FechaPublicacion, FechaPresentacion, CodigoTarea, Archivo) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iiissssssss", 
            $codigo, $numero, $asignatura, $unidad, $descripcionU, 
            $tarea, $descripcionT, $fechaPu, $fechaPre, $CodigoTarea, $archivoRutaBD);
        
        if (!$stmt->execute()) {
            throw new Exception("Error al registrar");
        }
        
    } elseif ($proceso === 'Edicion' && !empty($id)) {
        $sql = "UPDATE planificacion_tareas SET 
                idDocente = ?, idNumeroAsignacion = ?, idAsignatura = ?, Unidad = ?, DescripcionUnidad = ?, 
                Tarea = ?, DescripcionTarea = ?, FechaPublicacion = ?, FechaPresentacion = ?, CodigoTarea = ?";
        
        if (!empty($archivoRutaBD)) {
            $sql .= ", Archivo = ? WHERE idPlanificacion = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("iiissssssssi", 
                $codigo, $numero, $asignatura, $unidad, $descripcionU, 
                $tarea, $descripcionT, $fechaPu, $fechaPre, $CodigoTarea, $archivoRutaBD, $id);
        } else {
            $sql .= " WHERE idPlanificacion = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("iiisssssssi", 
                $codigo, $numero, $asignatura, $unidad, $descripcionU, 
                $tarea, $descripcionT, $fechaPu, $fechaPre, $CodigoTarea, $id);
        }
        
        if (!$stmt->execute()) {
            throw new Exception("Error al actualizar");
        }
    }

    $conexion->commit();
    http_response_code(200); // OK
    exit();

} catch (Exception $e) {
    $conexion->rollback();
    if (!empty($archivoRuta)) {
        @unlink($archivoRuta);
    }
    header("HTTP/1.1 500 Internal Server Error");
    exit();
}
?>