<?php
include '../conexion.php';
header('Content-Type: application/json');



// Si solo se manda el ID, asumimos que es para obtener los datos
if (isset($_POST['id']) && !isset($_POST['titulo'])) {
    $id = intval($_POST['id']);

    $query = mysqli_query($conexion, "SELECT * FROM publicaciones WHERE id = $id");

    if (!$query) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error en la consulta: ' . mysqli_error($conexion)
        ]);
        exit;
    }

    if ($row = mysqli_fetch_assoc($query)) {
        echo json_encode([
            'status' => 'success',
            'data' => $row
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Publicación no encontrada'
        ]);
    }
    exit;
}

// Si llega título (y demás), asumimos que es para guardar
if (
    isset($_POST['id']) && isset($_POST['titulo']) && isset($_POST['contenido'])
) {
    $id = intval($_POST['id']);
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $imagen = $_FILES['archivo'] ?? null;


    if ($imagen && $imagen['error'] === UPLOAD_ERR_OK) {
       $nombreUnico = uniqid() . '_' . basename($imagen['name']);
       $rutaImagen = '../img/' . $nombreUnico;
       move_uploaded_file($imagen['tmp_name'], $rutaImagen);
       $rutaFinal = 'img/' . $nombreUnico;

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
        echo json_encode([
            'status' => 'error',
            'message' => 'Error al actualizar: ' . $stmt->error
        ]);
    }
    exit;
}

// Si no se cumple ninguno de los dos casos:
echo json_encode([
    'status' => 'error',
    'message' => 'Parámetros incompletos'
]);
?>
