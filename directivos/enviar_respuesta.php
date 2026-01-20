<?php
session_start();
include '../admin/conexion.php';

// 1. Verificar sesión y permisos
if (!isset($_SESSION['NombreUsuario']) || $_SESSION["NivelUsuario"] != 4) {
    header('Location: ../login.php');
    exit();
}

// 2. Validar datos recibidos
$campos_requeridos = ['idMensaje', 'correo_institucional', 'respuesta'];
foreach ($campos_requeridos as $campo) {
    if (empty($_POST[$campo])) {
        die('<script>alert("Error: Falta el campo '.$campo.'"); window.history.back();</script>');
    }
}

// 3. Sanitizar datos
$idMensaje = intval($_POST['idMensaje']);
$correo_institucional = filter_var($_POST['correo_institucional'], FILTER_SANITIZE_EMAIL);
$respuesta = htmlspecialchars($_POST['respuesta']);

// 4. Guardar en base de datos
try {
    $sql = "INSERT INTO respuestas_mensajes 
            (idMensaje, respuesta, correo_institucional, fecha_respuesta) 
            VALUES (?, ?, ?, NOW())";
    
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("iss", $idMensaje, $respuesta, $correo_institucional);
    
    if ($stmt->execute()) {
        echo '<script>alert("Respuesta guardada con éxito!"); window.location.href="mensajes.php";</script>';
    } else {
        throw new Exception("Error al guardar: ".$conexion->error);
    }
} catch (Exception $e) {
    die('<script>alert("'.addslashes($e->getMessage()).'"); window.history.back();</script>');
}
?>