<?php
session_start();
include '../admin/conexion.php';

if (isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 2) {
        $user = $_SESSION['NombreUsuario'];
        $codigo = $_SESSION["Codigo"];


 // Verificar si enseña Informática o Riesgos Digitales
        $tienePermisoRiesgos = false;
        $verificarAsignaturas = mysqli_query($conexion, "
            SELECT a.NombreAsignatura 
            FROM asignaciones asi
            INNER JOIN asignaturas a ON asi.idAsignatura = a.idAsignatura
            WHERE asi.idDocente = $codigo
            AND (a.NombreAsignatura LIKE '%Informática%'
                OR a.NombreAsignatura LIKE '%Riesgos Digitales%')
        ");
        if (mysqli_num_rows($verificarAsignaturas) > 0) {
            $tienePermisoRiesgos = true;
        }

        // Foto y nombre
        $foto = '';
        $docente = '';
        $consulta = $conexion->query("SELECT Foto FROM docentes WHERE idDocente = $codigo");
        if ($row = $consulta->fetch_array()) {
            $foto = $row['Foto'];
        }

        $consulta2 = $conexion->query("SELECT CONCAT(NombresDocente, ' ', ApellidosDocente) AS Docente FROM docentes WHERE idDocente = $codigo");
        if ($row2 = $consulta2->fetch_array()) {
            $docente = $row2['Docente'];
        }
        
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Riesgos Digitales</title>
    <link rel="shortcut icon" href="../imagenes/Logo_ITST.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/bootstrap.css">
    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
</head>
<body>
<?php include('menu_inicio_docente.php'); ?>
<br><br><br><br><br><br>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="col-md-3"><img src="../" width="80" height="80" class="img-responsive"></div>
            <div class="col-md-6"><img src="../imagenes/banerDoc.png" class="img-responsive"></div>
            <div class="col-md-3">
                <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
            </div>
        </div>
        <div class="col-lg-12">
            <ol class="breadcrumb">
                <li><a href="../index.php">Inicio</a></li>
                <li><a href="docentes.php">Docentes</a></li>
                <li class="active">Publicaciones RD</li>
            </ol>
        </div>
        <?php include('menu_docente.php'); ?>
        <div class="col-md-9">
            <h3>Docente conectado: <b style="color:green;"><?php echo $docente ?></b></h3>
            <p>En esta sección podrá subir publicaciones para el panel Riesgos Digitales.</p>
        
        <h3 class="text-center">Administrar Riesgos Digitales</h3>
        <button class="btn btn-warning" data-toggle="modal" data-target="#modalRiesgo">Nueva Publicación</button>
        <br><br>

    <table class="table table-bordered table-hover">
        <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Contenido</th>
            <th>Imagen</th>
            <th>Video</th>
            <th>Enlace YouTube</th>
            <th>Fecha</th>
            <th>Opciones</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $consulta = mysqli_query($conexion, "SELECT * FROM publicaciones_riesgos WHERE idDocente = $codigo ORDER BY fecha DESC");
        while ($row = mysqli_fetch_assoc($consulta)) {
            echo '<tr>';
            echo '<td>' . $row['id'] . '</td>';
            echo '<td>' . htmlspecialchars($row['titulo']) . '</td>';
            echo '<td>' . htmlspecialchars($row['contenido']) . '</td>';

            // Imagen
            echo '<td>';
            echo $row['imagen'] ? '<img src="riesgos/archivos/' . $row['imagen'] . '" width="100">' : 'No';
            echo '</td>';

            // Video
            echo '<td>';
            echo $row['video'] ? '<video width="150" controls><source src="riesgos/archivos/' . $row['video'] . '" type="video/mp4"></video>' : 'No';
            echo '</td>';

            // YouTube
            echo '<td>';
            echo $row['enlace_youtube'] ? '<a href="' . $row['enlace_youtube'] . '" target="_blank">Ver</a>' : 'No';
            echo '</td>';

            echo '<td>' . $row['fecha'] . '</td>';

            // Botones de acción
           echo '<td style="text-align:center;">
                    <a href="#" class="btn-editar-riesgo" 
                        data-id="' . $row['id'] . '"
                        data-titulo="' . htmlspecialchars($row['titulo']) . '"
                        data-contenido="' . htmlspecialchars($row['contenido']) . '"
                        data-enlace="' . htmlspecialchars($row['enlace_youtube']) . '"
                        data-imagen="' . $row['imagen'] . '"
                        data-video="' . $row['video'] . '"
                        data-toggle="modal" data-target="#modalEditarRiesgo">
                        <img src="/Proyecto SIAD/docentes/riesgos/img/lapiz.png" width="25" title="Editar">
                   </a>
                     
                    <a href="/Proyecto SIAD/docentes/riesgos/eliminar_riesgo.php?id=' . $row['id'] . '" onclick="return confirm(\'¿Estás seguro de eliminar esta publicación?\')">
                        <img src="/Proyecto SIAD/docentes/riesgos/img/delete.png" width="25" title="Eliminar">
                    </a>
                </td>';


            echo '</tr>';
        }

        ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal fade" id="modalRiesgo" tabindex="-1" role="dialog" aria-labelledby="modalLabel">
  <div class="modal-dialog" role="document">
    <form action="admin_riesgos.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="idDocente" value="<?php echo $codigo; ?>">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Nueva Publicación</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Título:</label>
                    <input type="text" name="titulo" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Contenido:</label>
                    <textarea name="contenido" class="form-control" required></textarea>
                </div>
                <div class="form-group">
                    <label>Imagen:</label>
                    <input type="file" name="imagen" class="form-control">
                </div>
                <div class="form-group">
                    <label>Video:</label>
                    <input type="file" name="video" class="form-control">
                </div>
                <div class="form-group">
                    <label>Enlace de YouTube:</label>
                    <input type="url" name="enlace_youtube" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Guardar</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </form>
  </div>
</div>

<!-- Modal Editar Riesgo -->
<div class="modal fade" id="modalEditarRiesgo" tabindex="-1" role="dialog" aria-labelledby="editarModalLabel">
  <div class="modal-dialog" role="document">
    <form action="riesgos/guardar_edicion_riesgo.php" method="POST" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="editarModalLabel">Editar Publicación</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="id" id="edit-id">

        <div class="form-group">
          <label>Título:</label>
          <input type="text" name="titulo" class="form-control" id="edit-titulo" required>
        </div>

        <div class="form-group">
          <label>Contenido:</label>
          <textarea name="contenido" class="form-control" rows="4" id="edit-contenido"></textarea>
        </div>

        <div class="form-group">
          <label>Imagen actual:</label>
          <div id="edit-imagen-preview"></div>
          <input type="file" name="imagen" class="form-control">
        </div>

        <div class="form-group">
          <label>Video actual:</label>
          <div id="edit-video-preview"></div>
          <input type="file" name="video" class="form-control">
        </div>

        <div class="form-group">
          <label>Enlace de YouTube:</label>
          <input type="text" name="enlace_youtube" class="form-control" id="edit-enlace">
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Guardar Cambios</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
      </div>
    </form>
  </div>
</div>


<?php
// Guardar en base de datos si es POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = mysqli_real_escape_string($conexion, $_POST['titulo']);
    $contenido = mysqli_real_escape_string($conexion, $_POST['contenido']);
    $enlace_youtube = mysqli_real_escape_string($conexion, $_POST['enlace_youtube']);
    $idDocente = intval($_POST['idDocente']);
    $fecha = date('Y-m-d');
    $imagenNombre = '';
    $videoNombre = '';

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $imagenNombre = 'img_' . time() . '_' . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], 'riesgos/archivos/' . $imagenNombre);
    }

    if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) {
        $videoNombre = 'vid_' . time() . '_' . basename($_FILES['video']['name']);
        move_uploaded_file($_FILES['video']['tmp_name'], 'riesgos/archivos/' . $videoNombre);
    }

    $sql = "INSERT INTO publicaciones_riesgos (titulo, contenido, imagen, video, enlace_youtube, fecha, idDocente)
            VALUES ('$titulo', '$contenido', '$imagenNombre', '$videoNombre', '$enlace_youtube', '$fecha', $idDocente)";
    mysqli_query($conexion, $sql);
    echo '<script>window.location.href = "admin_riesgos.php";</script>';
}
?>

<script>
$(document).ready(function () {
  $('.btn-editar-riesgo').on('click', function () {
    const id = $(this).data('id');
    const titulo = $(this).data('titulo');
    const contenido = $(this).data('contenido');
    const enlace = $(this).data('enlace');
    const imagen = $(this).data('imagen');
    const video = $(this).data('video');

    $('#edit-id').val(id);
    $('#edit-titulo').val(titulo);
    $('#edit-contenido').val(contenido);
    $('#edit-enlace').val(enlace);

    $('#edit-imagen-preview').html(imagen ? `<img src="riesgos/archivos/${imagen}" width="100">` : 'No');
    $('#edit-video-preview').html(video ? `<video width="150" controls><source src="riesgos/archivos/${video}"></video>` : 'No');
  });
});
</script>

</body>
</html>
<?php
    } else {
        echo '<script>alert("No tienes los permisos para acceder a esta página.");</script>';
        echo '<script>window.location="../login.php";</script>';
    }
} else {
    echo '<script>window.location="../login.php";</script>';
}
?>
