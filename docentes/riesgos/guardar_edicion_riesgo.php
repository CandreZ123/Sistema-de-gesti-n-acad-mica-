<?php
session_start();
include '../../admin/conexion.php';

if (!isset($_SESSION['Codigo']) || $_SESSION["NivelUsuario"] != 2) {
    echo '<script>alert("No autorizado"); window.location="../login.php";</script>';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $titulo = mysqli_real_escape_string($conexion, $_POST['titulo']);
    $contenido = mysqli_real_escape_string($conexion, $_POST['contenido']);
    $enlace_youtube = mysqli_real_escape_string($conexion, $_POST['enlace_youtube']);
    $fecha = date('Y-m-d');

    // Obtener info actual
    $consulta = mysqli_query($conexion, "SELECT imagen, video FROM publicaciones_riesgos WHERE id = $id");
    $datosActuales = mysqli_fetch_assoc($consulta);

    $imagenNombre = $datosActuales['imagen'];
    $videoNombre = $datosActuales['video'];

    $ruta = 'archivos/';

    // Imagen nueva
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        if ($imagenNombre && file_exists($ruta . $imagenNombre)) {
            unlink($ruta . $imagenNombre); // elimina anterior
        }
        $imagenNombre = 'img_' . time() . '_' . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta . $imagenNombre);
    }

    // Video nuevo
    if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) {
        if ($videoNombre && file_exists($ruta . $videoNombre)) {
            unlink($ruta . $videoNombre); // elimina anterior
        }
        $videoNombre = 'vid_' . time() . '_' . basename($_FILES['video']['name']);
        move_uploaded_file($_FILES['video']['tmp_name'], $ruta . $videoNombre);
    }

    // Actualizar
    $sql = "UPDATE publicaciones_riesgos SET 
                titulo = '$titulo',
                contenido = '$contenido',
                imagen = '$imagenNombre',
                video = '$videoNombre',
                enlace_youtube = '$enlace_youtube',
                fecha = '$fecha'
            WHERE id = $id";

    if (mysqli_query($conexion, $sql)) {
        echo '<script>alert("Publicación actualizada correctamente"); window.location="../admin_riesgos.php";</script>';
    } else {
        echo '<script>alert("Error al actualizar"); window.history.back();</script>';
    }

} else {
    echo '<script>alert("Acceso inválido"); window.location="../admin_riesgos.php";</script>';
}
?>
