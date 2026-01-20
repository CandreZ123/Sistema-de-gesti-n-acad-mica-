<?php
require('../../admin/conexion.php');

header('Content-Type: application/json'); // Importante para AJAX

$response = [];

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // 1. Obtener el nombre del archivo
    $sqlArchivo = "SELECT Archivo FROM material_didactico WHERE CodigoMaterial = '$id'";
    $resultadoArchivo = mysqli_query($conexion, $sqlArchivo);

    if ($resultadoArchivo && mysqli_num_rows($resultadoArchivo) > 0) {
        $filaArchivo = mysqli_fetch_assoc($resultadoArchivo);
        $archivoNombre = $filaArchivo['Archivo'];
        $rutaArchivo = __DIR__ . "/pdf/archivos/" . $archivoNombre;

        // 2. Eliminar el archivo si existe
        if (file_exists($rutaArchivo)) {
            unlink($rutaArchivo);
        }
    }

    // 3. Eliminar el registro de la base de datos
    $sql = "DELETE FROM material_didactico WHERE CodigoMaterial = '$id'";
    if (mysqli_query($conexion, $sql)) {
        $response['success'] = true;
        $response['message'] = "Material eliminado correctamente.";
    } else {
        $response['success'] = false;
        $response['error'] = "Error al eliminar el material: " . mysqli_error($conexion);
    }
} else {
    $response['success'] = false;
    $response['error'] = "ID no recibido.";
}

mysqli_close($conexion);

// Devolver respuesta en formato JSON
echo json_encode($response);
?>
