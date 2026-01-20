<?php
session_start();
include '../admin/conexion.php';

$estudiante_id = $_SESSION['Codigo'];
$estado = $_POST['estado_emocional'];
$acoso = $_POST['ha_recibido_acoso'];
$red = $_POST['tiene_red_apoyo'];
$comentarios = mysqli_real_escape_string($conexion, $_POST['comentarios']);
$fecha = date('Y-m-d');

// Guardar en tabla bienestar_emocional
mysqli_query($conexion, "INSERT INTO bienestar_emocional (estudiante_id, fecha, estado_emocional, ha_recibido_acoso, tiene_red_apoyo, comentarios)
                         VALUES ($estudiante_id, '$fecha', '$estado', '$acoso', '$red', '$comentarios')");

// Marcar como respondido
mysqli_query($conexion, "UPDATE encuesta_pendiente SET respondido = 1 WHERE estudiante_id = $estudiante_id AND respondido = 0");

echo "<script>alert('Gracias por responder la encuesta.'); window.location='estudiantes.php';</script>";
?>
