<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>ITST Zapatoca</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/modern-business.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link rel="shortcut icon" href="imagenes/Logo_ITST.png" type="image/x-icon">

    <link href="https://fonts.googleapis.com/css2?family=Rock+Salt&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<?php include('includes/menuPublico.php') ?>
<?php if (!file_exists('admin/conexion.php')) {
    die("Error: No se encontró el archivo admin/conexion.php. Verifica la ruta.");
} else {
    include('admin/conexion.php');
} ?>




<!-- Header Carousel -->
<header id="myCarousel" class="carousel slide">
    <ol class="carousel-indicators">
        <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
        <li data-target="#myCarousel" data-slide-to="1"></li>
        <li data-target="#myCarousel" data-slide-to="2"></li>
        <li data-target="#myCarousel" data-slide-to="3"></li>
    </ol>

    <div class="carousel-inner">
        <div class="item active">
            <div class="fill" style="background-image:url('imagenes/7.jpg');"></div>
        </div>
        <div class="item">
            <div class="fill" style="background-image:url('imagenes/12.jpg');"></div>
        </div>
        <div class="item">
            <div class="fill" style="background-image:url('imagenes/itst11.jpeg');"></div>
        </div>
        <div class="item">
            <div class="fill" style="background-image:url('imagenes/5.jpg');"></div>
        </div>
        <div class="item">
            <div class="fill" style="background-image:url('imagenes/11.jpg');"></div>
        </div>
    </div>

    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
        <span class="icon-prev"></span>
    </a>
    <a class="right carousel-control" href="#myCarousel" data-slide="next">
        <span class="icon-next"></span>
    </a>
</header>

<!-- Page Content -->
<div class="container">

    <!-- Sección de Bienvenida -->
    <div class="row text-center">
        <div class="col-lg-12">
           <h1 class="page-header">Instituto Técnico Santo Tomás Zapatoca</h1>
        </div>
       </div>

   
<!-- Sección de Publicaciones Recientes -->
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="page-header">Últimas Publicaciones</h2>
        </div>
    </div>

   <div class="row publicaciones-container">
    <?php
    $ver_todas = isset($_GET['ver_todas']) ? true : false;
    $limite = $ver_todas ? "" : "LIMIT 12";

    $consulta = "SELECT p.*, u.NombreUsuario as autor 
                 FROM publicaciones p
                 JOIN usuarios u ON p.usuario_id = u.idUsuario
                 ORDER BY p.fecha DESC $limite";

    $resultado = mysqli_query($conexion, $consulta);
if (mysqli_num_rows($resultado) > 0) {
    while ($publicacion = mysqli_fetch_assoc($resultado)) {
        $idModal = 'modal_' . $publicacion['id'];
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 tarjeta-publicacion">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h4><?php echo htmlspecialchars($publicacion['titulo']); ?></h4>

                        <!-- Mostrar imagen, video o documento si existe -->
                        <?php if (!empty($publicacion['archivo'])): ?>
                             <?php
                                $archivo = htmlspecialchars($publicacion['archivo']);
                                $extension = pathinfo($archivo, PATHINFO_EXTENSION);
                                $ruta = "/proyecto SIAD/admin/mensajes/uploads/$archivo";

                        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                                    echo "<img src='$ruta' class='img-responsive' style='max-width:100%; height:auto;'>";
                                } elseif (in_array($extension, ['mp4', 'webm', 'ogg'])) {
                                    echo "<video controls style='max-width:100%; height:auto;'>
                                            <source src='$ruta' type='video/$extension'>
                                          </video>";
                                } elseif (in_array($extension, ['pdf', 'doc', 'docx', 'ppt', 'pptx'])) {
                                    echo "<iframe src='$ruta' width='100%' height='300px'></iframe>";
                                }
                                ?>
                            <?php endif; ?>


                    <p><?php echo nl2br(htmlspecialchars(substr($publicacion['contenido'], 0, 100))) . '...'; ?></p>
                    <p><strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($publicacion['fecha'])); ?></p>
                    
                    <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#<?php echo $idModal; ?>">
                        Ver más
                    </button>
                </div>
            </div>
        </div>

            <!-- Modal -->
            <div class="modal fade" id="<?php echo $idModal; ?>" tabindex="-1" role="dialog" aria-labelledby="titulo_<?php echo $publicacion['id']; ?>" aria-hidden="true">
              <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="titulo_<?php echo $publicacion['id']; ?>">
                        <?php echo htmlspecialchars($publicacion['titulo']); ?>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <p><strong>Autor:</strong> <?php echo htmlspecialchars($publicacion['autor']); ?></p>
                    <p><strong>Fecha:</strong> <?php echo date('d/m/Y H:i', strtotime($publicacion['fecha'])); ?></p>
                    <p><?php echo nl2br(htmlspecialchars($publicacion['contenido'])); ?></p>

                    <?php if (!empty($publicacion['archivo'])):
                        $archivo = htmlspecialchars($publicacion['archivo']);
                        $extension = pathinfo($archivo, PATHINFO_EXTENSION);
                        $ruta = "/proyecto SIAD/admin/mensajes/uploads/$archivo";

                        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                            echo "<img src='$ruta' class='img-fluid'>";
                        } elseif (in_array($extension, ['mp4', 'webm', 'ogg'])) {
                            echo "<video controls class='w-100'>
                                    <source src='$ruta' type='video/$extension'>
                                  </video>";
                        } elseif (in_array($extension, ['pdf', 'doc', 'docx', 'ppt', 'pptx'])) {
                            echo "<iframe src='$ruta' width='100%' height='400px'></iframe>";
                        }
                    endif; ?>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                  </div>
                </div>
              </div>
            </div>
            <?php
        }
    } else {
        echo "<p class='text-center'>No hay publicaciones recientes.</p>";
    }
    ?>
</div>


    <!-- Botón para ver todas las publicaciones -->
    <div class="row">
        <div class="col-lg-12 text-center">
            <?php if (!$ver_todas): ?>
                <a href="?ver_todas=1" class="btn btn-primary">Ver Todas las Publicaciones</a>
            <?php endif; ?>
        </div>
    </div>
</div>
<hr>

<div class="icon-buttons-container">
 <a href="https://www.mineducacion.gov.co/" target="_blank" class="icon-btn">
    <i class="fas fa-graduation-cap"></i>
    <span>Min. Educación</span>
</a>
<a href="https://santander.gov.co" target="_blank" class="icon-btn">
    <i class="fas fa-gavel"></i>
    <span>Gobernación</span>
</a>
<a href="https://www.educacionbogota.edu.co/" target="_blank" class="icon-btn">
    <i class="fas fa-chalkboard-teacher"></i>
    <span>Secretaría Educación</span>
</a>
<a href="https://www.icfes.gov.co/" target="_blank" class="icon-btn">
    <i class="fas fa-pen-nib"></i>
    <span>Pruebas ICFES</span>
</a>
<a href="https://www.colombiaaprende.edu.co/" target="_blank" class="icon-btn">
    <i class="fas fa-laptop-code"></i>
    <span>Colombia Aprende</span>
</a>
<a href="https://www.fopep.gov.co/" target="_blank" class="icon-btn">
    <i class="fas fa-id-card"></i>
    <span>FOPEP</span>
</a>
</div>

<style>
/* Contenedor de las tarjetas */
.publicaciones-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
}

/* Tarjeta adaptable a 4 por fila */
.tarjeta-publicacion {
    flex: 0 0 calc(25% - 15px);
    max-width: calc(25% - 15px);
    display: flex;
    flex-direction: column;
}

/* Tarjeta interna panel ocupa toda la altura */
.tarjeta-publicacion .panel {
    flex: 1;
    display: flex;
    flex-direction: column;
    height: 100%;
}

/* Imágenes, videos e iframes dentro de las tarjetas */
.panel-body img,
.panel-body video,
.panel-body iframe {
    width: 100%;
    height: auto;
    border-radius: 8px;
    margin-bottom: 10px;
}

/* Compatibilidad con clases Bootstrap */
.publicaciones-container > .col-lg-3,
.publicaciones-container > .col-md-4,
.publicaciones-container > .col-sm-6 {
    display: flex;
}

/* Responsivo para tablets */
@media (max-width: 992px) {
    .tarjeta-publicacion {
        flex: 0 0 calc(50% - 15px);
        max-width: calc(50% - 15px);
    }
}

/* Responsivo para celulares */
@media (max-width: 600px) {
    .tarjeta-publicacion {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

/* Estilo del panel visual */
.panel {
    display: flex;
    flex-direction: column;
    background: white;
    border-radius: 12px;
    padding: 15px;
    box-shadow: 0px 0px 15px rgba(75, 71, 75, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Contenido alineado dentro del panel */
.panel-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

/* Efecto hover */
.panel:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0px 0px 25px rgba(88, 87, 88, 0.5);
}

/* Título de la tarjeta */
.panel h4 {
    color: #ffffff;
    text-shadow: 0px 0px 8px rgba(43, 44, 44, 0.7);
}

/* Botón personalizado */
.btn-primary {
    margin-top: 20px;
    padding: 12px 25px;
    font-size: 14px;
    font-weight: bold;
    border-radius: 8px;
    background: linear-gradient(90deg, rgba(80, 75, 76, 0.9), rgba(78, 85, 85, 0.5));
    color: #ffffff;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0px 0px 10px rgba(0, 255, 255, 0.18);
    background-size: 200% 200%;
    animation: moverColores 3s infinite linear;
}

/* Hover del botón */
.btn-primary:hover {
    box-shadow: 0px 0px 20px rgba(62, 60, 62, 0.8);
    transform: scale(1.05);
}

/* Animación del fondo del botón */
@keyframes moverColores {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Estilos para contenido multimedia dentro de modales */
.modal-body img,
.modal-body video,
.modal-body iframe {
    max-width: 100%;
    height: auto;
    display: block;
    margin: 0 auto;
    border-radius: 8px;
}

/* Modal responsive en celular */
@media (max-width: 600px) {
    .modal-dialog {
        width: 95% !important;
        margin: auto;
    }
}
</style>


<hr>
</div>

<script src="js/jquery.js"></script>
<script src="js/back-to-top.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
    $('.carousel').carousel({
        interval: 5000
    });
</script>

<?php include('includes/footer.php'); ?>

<style>
   
  /* Contenedor flexible centrado y moderno */
.icon-buttons-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  align-items: center;
  gap: 60px;
  padding: 10px 10px;
  background: radial-gradient(circle at center,rgba(42, 9, 39, 0.08) 0%,rgba(24, 9, 24, 0.1) 100%);
}

/* Botones sin fondo, con brillo y efecto flotante */
.icon-btn {
  background: transparent;
  color:rgba(36, 120, 124, 0.44);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  font-weight: 900;
  font-size: 1rem;
  transition: transform 0.3s ease, color 0.3s ease;
  cursor: pointer;
  position: relative;
}

/* Efecto de neón suave al icono */
.icon-btn i {
  font-size: 3.8rem;
  margin-bottom: 10px;
  color:rgba(109, 10, 59, 0.38);
  text-shadow: 
    0 0 5pxrgba(234, 0, 255, 0.36),
    0 0 15pxrgba(255, 0, 128, 0.31),
    0 0 25pxrgba(255, 0, 200, 0.29);
  transition: text-shadow 0.3s ease, transform 0.3s ease;
}

/* Texto con efecto digital */
.icon-btn span {
  text-align: center;
  font-family: 'Orbitron', sans-serif;
  color: #ffffffcc;
  text-shadow: 0 0 4px #00f2ff;
  
}

.icon-btn:hover i {
  text-shadow: 
    0 0 8pxrgba(47, 41, 46, 0.36),
    0 0 20pxrgba(69, 60, 68, 0.25),
    0 0 35pxrgba(56, 44, 54, 0.29);
  transform: scale(1.2);
  color:rgba(6, 158, 148, 0.6);
}

.icon-btn:hover span {
  color:rgb(153, 131, 149);
  text-shadow: 0 0 6px #ff4ddb;
}

/* Responsive para móviles */
@media (max-width: 700px) {
  .icon-btn i {
    font-size: 2.7rem;
    margin-bottom: 6px;
  }

  .icon-btn span {
    font-size: 0.85rem;
  }
}
.page-header {
  font-family: 'Freestyle Script', cursive;
  font-size: 3rem;
  font-weight: normal;
  color: #f8f9fa;
  text-align: center;
  text-shadow:
    2px 2px 4px rgba(0, 0, 0, 0.5),
    -2px -2px 4px rgba(0, 0, 0, 0.3),
    3px 3px 10px rgba(0, 0, 0, 0.25);
  margin-bottom: 30px;
}

@media (max-width: 700px) {
  .page-header {
    font-size: 2rem;
  }
}

</style>

</body>
</html>
