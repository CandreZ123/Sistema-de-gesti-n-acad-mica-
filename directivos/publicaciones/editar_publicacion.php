<?php
include($_SERVER['DOCUMENT_ROOT'] . '/Proyecto SIAD/admin/conexion.php');
header('Content-Type: application/json');

// Obtener publicación para editar
if (isset($_POST['id']) && !isset($_POST['titulo'])) {
    $id = intval($_POST['id']);
    $query = mysqli_query($conexion, "SELECT * FROM publicaciones WHERE id = $id");

    if (!$query) {
        echo json_encode(['status' => 'error', 'message' => 'Error en la consulta: ' . mysqli_error($conexion)]);
        exit;
    }

    if ($row = mysqli_fetch_assoc($query)) {
        echo json_encode(['status' => 'success', 'data' => $row]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Publicación no encontrada']);
    }
    exit;
}

// Guardar cambios (editar)
if (isset($_POST['id'], $_POST['titulo'], $_POST['contenido'])) {
    $id = intval($_POST['id']);
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $imagen = $_FILES['imagen'] ?? null;

    if ($imagen && $imagen['error'] === UPLOAD_ERR_OK) {
        // Crear nombre único
        $nombreArchivo = time() . '_' . basename($imagen['name']);

        // Evitar errores por espacio en carpeta
        $directorio = str_replace(' ', '_', $_SERVER['DOCUMENT_ROOT'] . '/Proyecto_SIAD/admin/mensajes/uploads/');
        $rutaImagen = $directorio . $nombreArchivo;
        $rutaFinal = 'admin/mensajes/uploads/' . $nombreArchivo;

        // Crear directorio si no existe
        if (!file_exists($directorio)) {
            mkdir($directorio, 0775, true);
        }

        if (!move_uploaded_file($imagen['tmp_name'], $rutaImagen)) {
            echo json_encode(['status' => 'error', 'message' => '❌ No se pudo guardar la imagen en el servidor']);
            exit;
        }

        $sql = "UPDATE publicaciones SET titulo = ?, contenido = ?, imagen = ? WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssi", $titulo, $contenido, $rutaFinal, $id);
    } else {
        $sql = "UPDATE publicaciones SET titulo = ?, contenido = ? WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssi", $titulo, $contenido, $id);
    }

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => '❌ Error al actualizar: ' . $stmt->error]);
    }
    exit;
}

// Si no se cumple ninguna condición
echo json_encode(['status' => 'error', 'message' => 'Parámetros incompletos']);
?>
