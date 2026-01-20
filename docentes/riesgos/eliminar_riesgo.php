<?php
session_start();
include '../../admin/conexion.php';

if (!isset($_SESSION['Codigo']) || $_SESSION["NivelUsuario"] != 2) {
    echo '<script>alert("No autorizado"); window.location="../login.php";</script>';
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Buscar nombres de archivo antes de eliminar
    $consulta = mysqli_query($conexion, "SELECT imagen, video FROM publicaciones_riesgos WHERE id = $id");
    $fila = mysqli_fetch_assoc($consulta);

    if ($fila) {
        $imagen = $fila['imagen'];
        $video = $fila['video'];

        // Rutas absolutas de los archivos
        $rutaImagen = __DIR__ . '/archivos/' . $imagen;
        $rutaVideo  = __DIR__ . '/archivos/' . $video;

        // Borrar imagen si existe
        if (!empty($imagen) && file_exists($rutaImagen)) {
            unlink($rutaImagen);
        }

        // Borrar video si existe
        if (!empty($video) && file_exists($rutaVideo)) {
            unlink($rutaVideo);
        }

        // Eliminar registro de la base de datos
        $sql = "DELETE FROM publicaciones_riesgos WHERE id = $id";
        if (mysqli_query($conexion, $sql)) {
            echo '<script>alert("Publicación y archivos eliminados correctamente"); window.location="../admin_riesgos.php";</script>';
        } else {
            echo '<script>alert("Error al eliminar publicación"); window.history.back();</script>';
        }
    } else {
        echo '<script>alert("Publicación no encontrada"); window.history.back();</script>';
    }
} else {
    echo '<script>alert("ID inválido"); window.history.back();</script>';
}
?>
