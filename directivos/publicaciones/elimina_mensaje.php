<?php
include($_SERVER['DOCUMENT_ROOT'] . '/Proyecto SIAD/admin/conexion.php');
session_start();

header('Content-Type: application/json');

// 1. Validar sesión y permisos
if (!isset($_SESSION['Codigo']) || !isset($_SESSION['NivelUsuario']) || $_SESSION['NivelUsuario'] != 4) {
    echo json_encode(['status' => 'error', 'message' => '❌ Acceso no autorizado']);
    exit;
}

// 2. Validar el ID de la publicación
$id_publicacion = $_POST['id'] ?? 0;
if (!$id_publicacion || !is_numeric($id_publicacion)) {
    echo json_encode(['status' => 'error', 'message' => '❌ ID de publicación inválido']);
    exit;
}

// 3. Buscar el archivo asociado
$consulta = "SELECT archivo FROM publicaciones WHERE id = ?";
$stmt = mysqli_prepare($conexion, $consulta);
mysqli_stmt_bind_param($stmt, "i", $id_publicacion);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($resultado) == 0) {
    echo json_encode(['status' => 'error', 'message' => '❌ Publicación no encontrada']);
    exit;
}

$publicacion = mysqli_fetch_assoc($resultado);
$archivo = $publicacion['archivo'];

// 4. Eliminar el archivo si existe
if (!empty($archivo)) {
    $ruta_archivo = $_SERVER['DOCUMENT_ROOT'] . "/Proyecto SIAD/admin/mensajes/uploads/" . $archivo;
    if (file_exists($ruta_archivo)) {
        unlink($ruta_archivo);
    }
}

// 5. Eliminar la publicación de la base de datos
$sql = "DELETE FROM publicaciones WHERE id = ?";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_publicacion);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(['status' => 'success', 'message' => '✅ Publicación eliminada']);
} else {
    echo json_encode(['status' => 'error', 'message' => '❌ Error al eliminar: ' . mysqli_error($conexion)]);
}

// 6. Cerrar conexión
mysqli_stmt_close($stmt);
mysqli_close($conexion);
?>
