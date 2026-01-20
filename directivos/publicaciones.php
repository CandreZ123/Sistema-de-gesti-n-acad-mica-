<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/Proyecto SIAD/admin/conexion.php');


if(isset($_SESSION['NombreUsuario'])) {
     if ($_SESSION["NivelUsuario"] == 4) {
            $user = $_SESSION['NombreUsuario'];
              $codigo = $_SESSION["Codigo"];

              $consulta1 = mysqli_query($conexion, "SELECT Foto FROM directivos WHERE idDirectivo = '$codigo'");
                 
             while ($filas = $consulta1->fetch_array()) {

                         $foto=$filas['Foto'];                           
                 }

                  $consulta2 = $conexion->query("SELECT CONCAT(NombresDirectivo, ' ', ApellidosDirectivo) AS Directivo FROM directivos WHERE idDirectivo = $codigo");

                 while ($filas2 = $consulta2->fetch_array()) {

                         $directivo=$filas2['Directivo'];                           
                 }
        ?>
        
        <?php 
            $consulta="select IdGrupo, NumeroGrupo from grupos";
            $grupo = mysqli_query($conexion, $consulta);
        ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ITST Publicaciones</title>

<!-- Favicon -->
<link rel="shortcut icon" href="../imagenes/Logo_ITST.png" type="image/x-icon">

<!-- CSS -->
<link href="css/bootstrap.css" rel="stylesheet">
<link href="../css/modern-business.css" rel="stylesheet">
<link href="../css/estilo.css" rel="stylesheet">
<link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

<!-- JavaScript (ORDEN CORRECTO) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- jQuery (solo UNA vez) -->
<script src="js/bootstrap.min.js"></script> <!-- Bootstrap después de jQuery -->
<script src="js/back-to-top.js"></script>
<script src="js/functions.js"></script>
<script src="js/sweetalert.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="publicaciones/myjava.js"></script> <!-- Tu script al final -->

<!-- NO REPITAS jQuery, Bootstrap ni myjava.js en otros lugares -->


    
</head>
<body>
    <?php include('menu_inicio_directivo.php'); ?>
    <br><br><br><br>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-md-3"><img src="../imagenes/" width="80" height="80" class="img-responsive"></div>
                <div class="col-md-6">         
                    <img src="../imagenes/Directivos.png" class="img-responsive">
                </div>
                <div class="col-md-3">
                    <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                    <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
                </div>
            </div>
            <div class="col-lg-12">
                <ol class="breadcrumb">
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="directivos.php">Director</a></li>
                    <li class="active">Publicaciones</li>
                </ol>
            </div>
        </div> 

        <div class="row">
            <div class="col-md-9">
                <div class="container">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <center><h4><b>Administración de Publicaciones</b></h4></center>
                        </div>
                        <div class="panel-body">
                           
                                    <h4>&nbsp;</h4>
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#modalCrearPublicacion">
                                        <i class="fa fa-plus"></i> Crear Publicación
                                    </button>
                                </div>
                            </div>

                            <br>
                            <div class="registros" id="agrega-registros"></div>
                            <h4 style="font-weight: bold;"> 
                                        <?php
                                        $consulta = mysqli_query($conexion, "SELECT * FROM publicaciones");
                                        if ($consulta) {
                                            $numeroRegistros = mysqli_num_rows($consulta);
                                            echo "Registros Totales: $numeroRegistros";
                                        } else {
                                            echo "Error en la consulta";
                                        }
                                        ?>
                                    </h4>
                            <div class="row">
                                <div class="col-md-6">
                                    
                                </div>
                                <div class="col-md-6 text-right">
                                    <ul class="pagination" id="pagination"></ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>         
            </div>
        </div>
    </div>

    <style>
    /* Asegurarse de que todas las cajas tengan el mismo tamaño */
.table td {
    height: 80px; /* Ajusta este valor según sea necesario */
    vertical-align: middle; /* Centra el contenido verticalmente */
    text-align: center; /* Centra el texto */
}

/* Asegura que las imágenes no afecten el tamaño */
.table .archivo img {
    max-width: 40px;  /* Ajusta este valor según sea necesario */
    max-height: 40px;
    width: auto;
    height: auto;
}

/* Para las publicaciones, aplicar altura mínima para uniformidad */
.table td.titulo,
.table td.contenido {
    min-height: 100px; /* Fuerza a que las celdas tengan al menos 100px de altura */
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Esto también ayudará a que el texto no sobresalga del área de la celda */
.table td {
    word-wrap: break-word; /* Asegura que el texto largo se ajuste dentro de la celda */
}



    
</style>

<div class="panel-body">
    <div class="table-container">
        <div class="table-responsive">
            <table id="tabla-publicaciones" class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>Autor</th>
                        <th class="titulo">Título</th>
                        <th class="contenido">Contenido</th>
                        <th class="tipo">Tipo</th>
                        <th>Fecha</th>
                        <th class="archivo">Archivo</th>
                        <th class="acciones">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $consulta = "SELECT p.*, u.NombreUsuario as autor 
                                FROM publicaciones p
                                JOIN usuarios u ON p.usuario_id = u.idUsuario
                                ORDER BY p.fecha DESC";
                    $resultado = mysqli_query($conexion, $consulta);
                    
                    while($publicacion = mysqli_fetch_assoc($resultado)): 
                    ?>
                    <tr id="pub-<?php echo $publicacion['id']; ?>">
                        <td><?php echo htmlspecialchars($publicacion['autor']); ?></td>
                        <td class="titulo" title="<?php echo htmlspecialchars($publicacion['titulo']); ?>">
                            <?php echo htmlspecialchars(mb_strimwidth($publicacion['titulo'], 0, 30, "...")); ?>
                        </td>
                        <td class="contenido" title="<?php echo htmlspecialchars($publicacion['contenido']); ?>">
                            <?php echo htmlspecialchars(mb_strimwidth($publicacion['contenido'], 0, 50, "...")); ?>
                        </td>
                        <td class="tipo"><?php echo !empty($publicacion['tipo']) ? htmlspecialchars($publicacion['tipo']) : 'General'; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($publicacion['fecha'])); ?></td>
                        <td class="archivo">
                            <?php if(!empty($publicacion['archivo'])): ?>
                                <a href="/Proyecto SIAD/admin/mensajes/uploads/<?php echo htmlspecialchars($publicacion['archivo']); ?>" 
                                    target="_blank" class="btn  btn-sm" title="Ver">
                                    <img src="/Proyecto SIAD/directivos/images/verArchivo.png" alt="Ver" style="width: 25px; height: 25px;">
                                </a>

                            <?php else: ?>
                                <span class="text-muted">Ninguno</span>
                            <?php endif; ?>
                        </td>
                        <td class="acciones">
                            <div class="btn-group btn-group-md">
                                <button class="btn btn-editar" data-id="<?php echo $publicacion['id']; ?>" title="Editar">
                                    <img src="images/lapiz.png" alt="Editar" style="width: 20px; height: 20px;">
                                </button>

                                <button class="btn  btn-eliminar"
                                        data-id="<?php echo $publicacion['id']; ?>"
                                        data-url="/Proyecto SIAD/directivos/publicaciones/elimina_mensaje.php"
                                        title="Eliminar">
                                        <img src="/Proyecto SIAD/directivos/images/delete.png" alt="Eliminar" style="width: 20px; height: 20px;">
                                </button>


                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>



<script>
$(document).on("click", ".btn-eliminar", function() {
    var id = $(this).data("id");
    var url = $(this).data("url");

    if (confirm("¿Seguro que deseas eliminar esta publicación?")) {
        $.ajax({
            type: "POST",
            url: url,
            data: { id: id },
            dataType: "json",
            success: function(response) {
                alert(response.message);
                if (response.status === "success") {
                    $("#pub-" + id).remove(); // Elimina la fila de la tabla
                }
            },
            error: function() {
                alert("❌ Error en la solicitud");
            }
        });
    }
});
</script>

<!-- MODAL PARA CREAR PUBLICACIÓN -->
    <div class="modal fade" id="modalCrearPublicacion" tabindex="-1" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-pencil"></i> Crear Nueva Publicación</h4>
                </div>
                <div class="modal-body">
                    <form id="formCrearPublicacion" action="/Proyecto SIAD/directivos/publicaciones/crear_mensaje.php" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="titulo">Título:</label>
                            <input type="text" class="form-control" id="titulo" name="titulo" required>
                        </div>
                        <div class="form-group">
                            <label for="contenido">Contenido:</label>
                            <textarea class="form-control" id="contenido" name="contenido" rows="4" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="archivo">Adjuntar Imagen/Video/Documento:</label>
                            <input type="file" class="form-control" id="archivo" name="archivo">
                        </div>
                        <button type="submit" class="btn btn-success"><i class="fa fa-upload"></i> Publicar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function validarFormulario() {
            var titulo = document.getElementById("titulo").value;
            var contenido = document.getElementById("contenido").value;
            
            if (titulo.trim() === "" || contenido.trim() === "") {
                alert("Por favor, complete todos los campos obligatorios.");
                return false;
            }
            return true;
        }
    </script>


<!-- MODAL PARA EDITAR PUBLICACIÓN -->
<div class="modal fade" id="modalEditarPublicacion" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditarPublicacion" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><i class="fa fa-pencil"></i> Editar Publicación</h4>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit-id" name="id">
                    <div class="form-group">
                        <label for="edit-titulo">Título:</label>
                        <input type="text" class="form-control" id="edit-titulo" name="titulo" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-contenido">Contenido:</label>
                        <textarea class="form-control" id="edit-contenido" name="contenido" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="edit-archivo">Archivo:</label>
                        <input type="file" class="form-control" id="edit-archivo" name="archivo">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Guardar cambios</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>




</body>
</html>

<?php
     }
     else{
        echo '<script> alert("No Tienes los permisos para acceder a esta pagina.");</script>';
         echo '<script> window.location="../login.php"; </script>';
     }
}else{
 echo '<script> window.location="../login.php"; </script>';
}


?>
 