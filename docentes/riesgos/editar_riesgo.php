<?php
session_start();
include '../../admin/conexion.php';

if (!isset($_SESSION['Codigo']) || $_SESSION["NivelUsuario"] != 2) {
    echo '<script>alert("No autorizado"); window.location="../login.php";</script>';
    exit();
}

if (!isset($_GET['id'])) {
    echo '<script>alert("ID no válido"); window.location="../admin_riesgos.php";</script>';
    exit();
}

$id = intval($_GET['id']);
$resultado = mysqli_query($conexion, "SELECT * FROM publicaciones_riesgos WHERE id = $id");
$datos = mysqli_fetch_assoc($resultado);

if (!$datos) {
    echo '<script>alert("Publicación no encontrada"); window.location="../admin_riesgos.php";</script>';
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Riesgo</title>
    <link href="../css/bootstrap.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h3>Editar Publicación</h3>
    <form action="guardar_edicion_riesgo.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">

        <div class="form-group">
            <label>Título:</label>
            <input type="text" name="titulo" class="form-control" value="<?php echo htmlspecialchars($datos['titulo']); ?>" required>
        </div>

        <div class="form-group">
            <label>Contenido:</label>
            <textarea name="contenido" class="form-control" rows="4"><?php echo htmlspecialchars($datos['contenido']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Imagen actual:</label><br>
            <?php if ($datos['imagen']): ?>
                <img src="archivos/<?php echo $datos['imagen']; ?>" width="100"><br>
            <?php endif; ?>
            <label>Nueva imagen (opcional):</label>
            <input type="file" name="imagen">
        </div>

        <div class="form-group">
            <label>Video actual:</label><br>
            <?php if ($datos['video']): ?>
                <video width="150" controls><source src="archivos/<?php echo $datos['video']; ?>"></video><br>
            <?php endif; ?>
            <label>Nuevo video (opcional):</label>
            <input type="file" name="video">
        </div>

        <div class="form-group">
            <label>Enlace de YouTube:</label>
            <input type="text" name="enlace_youtube" class="form-control" value="<?php echo htmlspecialchars($datos['enlace_youtube']); ?>">
        </div>

        <input type="submit" value="Guardar Cambios" class="btn btn-success">
        <a href="../admin_riesgos.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
