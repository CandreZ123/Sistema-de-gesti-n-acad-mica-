<?php
include '../admin/conexion.php';

// Consulta para obtener las publicaciones con información del docente
$query = "SELECT p.*, d.NombresDocente, d.ApellidosDocente, d.Foto 
          FROM publicaciones_riesgos p
          JOIN docentes d ON p.idDocente = d.idDocente
          ORDER BY p.fecha DESC";
$result = $conexion->query($query);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>ITST Riesgos Digitales</title>
    <link rel="icon" href="img/1.png">
    <link rel="stylesheet" href="css/style2.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/loadingio/transition.css@v2.0.0/dist/transition.css" />
    
    <style>
    
      img, iframe {
        max-width: 100%;
        height: auto;
      }
      video, iframe {
        max-width: 100%;
        height: 360px;
      }
      
      .user-post p, .user-post h4 {
        word-wrap: break-word;
        overflow-wrap: break-word;
      }
      
      @media (max-width: 1200px) {
        .right {
          display: none;
        }
        .center {
          width: 70%;
        }
        .left {
          width: 30%;
        }
      }
      
      @media (max-width: 992px) {
        .container {
          transform: scale(0.95);
          transform-origin: top left;
          width: 105.26%;
        }
        
        .wrapper {
          flex-direction: column;
        }
        
        .left, .center {
          width: 100%;
        }
        
        .left-top, .left-bottom {
          display: flex;
          flex-wrap: wrap;
          justify-content: space-around;
        }
        
        .logo {
          margin: 10px;
        }
        
        .card1 {
          width: 45%;
          margin-bottom: 20px;
        }
      }
      
      @media (max-width: 768px) {
    .container {
        transform: scale(0.9);
        width: 111.11%;
        padding-bottom: 30px; /* Añade espacio para el menú fijo */
    }
    
    .menu {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: white;
        z-index: 1000;
        padding: 10px 0;
        box-shadow: 0 -2px 5px rgba(0,0,0,0.1);
    }
    
    .menu-icons {
        display: flex;
        justify-content: space-around;
    }
    
    body {
        padding-bottom: 60px;
    }
    
  
    .overflow-container {
        margin-bottom: 20px;
    }
}
        
        .user {
          justify-content: flex-end;
        }
        
        .user-icon, .user img {
          margin-left: 10px;
        }
        
        .card1 {
          width: 100%;
        }
        
        .story-cards, .story-cards1, .story-cards2, 
        .story-cards3, .story-cards4, .story-cards5, 
        .story-cards6 {
          flex: 0 0 calc(33.333% - 10px);
          margin: 5px;
        }
        
        body {
          padding-bottom: 60px; /* Espacio para el menú fijo */
        }
        
        @media (max-width: 576px) {
        .container {
          transform: scale(0.85);
          width: 117.65%;
        }
        
        .story-cards, .story-cards1, .story-cards2, 
        .story-cards3, .story-cards4, .story-cards5, 
        .story-cards6 {
          flex: 0 0 calc(50% - 10px);
        }
        
        .comment-icons {
          flex-direction: column;
          align-items: flex-start;
        }
        
        .comment-icons > div {
          margin-bottom: 10px;
        }
        
        body {
          font-size: 1.1rem;
        }
      }
      
      @media (max-width: 480px) {
        .container {
          transform: scale(0.8);
          width: 125%;
        }
        
        .left-top {
          justify-content: center;
        }
        
        .logo {
          flex: 0 0 30%;
          text-align: center;
        }
      }
    </style>
  </head>
  <body>
    <div class="container">
      <div class="main">
        <div class="wrapper">
          <!-- left section -->
          <div class="left">
            <div class="left-top ld ld-slide-rtl-in delay">
              <div class="logo fb">
                  <a href="/proyecto SIAD/index.php">
                    <img src="/proyecto SIAD/imagenes/Logo_ITST.png" alt="Facebook Logo" style="width: 100px;" />
                  </a>
                <span class="material-symbols-outlined"> more_horiz </span>
              </div>
              <div class="logo" id="contacto">
                <span class="material-symbols-outlined">group</span>
                <p>Contacto</p>
              </div>
              <div class="logo" id="galerias">
                <span class="material-symbols-outlined">storefront</span>
                <p>Galerías</p>
              </div>
              <div class="logo" id="ayuda">
                <span class="material-symbols-outlined">group</span>
                <p>Ayuda</p>
              </div>
              <div class="logo" id="login">
                <span class="material-symbols-outlined">live_tv</span>
                <p>Iniciar sesión</p>
              </div>
              <div class="logo" id="vermas">
                <span class="material-symbols-outlined drop-down">expand_more</span>
                <p>See More</p>
              </div>
            </div>
            <div class="left-bottom">
              <h2>books</h2>
              <div class="card1" data-url="/proyecto SIAD/riesgos/ver.php" >
                <div class="game-bg1"></div>
                <div class="game-text flex">
                  <div class="flex items-sep">
                    <div class="gm-details">
                      <h5>Impacto medioambiental</h5>
                     <p>27k Follower</p>
                    </div>
                    <div class="para-btn">
                      <p class="follow">Follow</p>
                    </div>
                  </div>
                  <div class="flex info">
                     <p>Tecnologia</p>
                    <span>.</span>
                    <span class="material-symbols-outlined">visibility</span>
                    <p>1.3k Watching</p>
                  </div>
                </div>
              </div>
              <div class="card1" data-url="/proyecto SIAD/riesgos/ver1.php">
                <div class="game-bg2"></div>
                <div class="game-text flex">
                  <div class="flex items-sep">
                    <div class="gm-details">
                      <h5>Riesgos Asociados al uso de la tecnologia</h5>
                      <p>24k Follower</p>
                    </div>
                    <div class="para-btn">
                      <p class="follow">Follow</p>
                    </div>
                  </div>
                  <div class="flex info">
                     <p>Riesgos</p>
                    <span>.</span>
                    <span class="material-symbols-outlined">visibility</span>
                    <p>1.3k Watching</p>
                  </div>
                </div>
              </div>
              <div class="card1"data-url="/proyecto SIAD/riesgos/ver2.php">
                <div class="game-bg1"></div>
                <div class="game-text flex">
                  <div class="flex items-sep">
                    <div class="gm-details">
                      <h5>Ciberacoso entre estudiantes</h5>
                       <p>44k Follower</p>
                    </div>
                    <div class="para-btn">
                      <p class="follow">Follow</p>
                    </div>
                  </div>
                  <div class="flex info">
                    <p>Ciberseguridad</p>
                    <span>.</span>
                    <span class="material-symbols-outlined">visibility</span>
                    <p>1.3k Watching</p>
                  </div>
                </div>
              </div>
              <div class="card1"data-url="/proyecto SIAD/riesgos/ver3.php">
                <div class="game-bg2"></div>
                <div class="game-text flex">
                  <div class="flex items-sep">
                    <div class="gm-details">
                      <h5>Protección de la identidad Digital</h5>
                      <p>14k Follower</p>
                    </div>
                    <div class="para-btn">
                      <p class="follow">Follow</p>
                    </div>
                  </div>
                  <div class="flex info">
                   <p>Curso Formativo</p>
                    <span>.</span>
                    <span class="material-symbols-outlined">visibility</span>
                    <p>1.3k Watching</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- center section -->
          <div class="center">
            <!-- status -->
            <div class="story">
                <div class="my-profile">
                  <div class="small-shape">
                    <span class="material-symbols-outlined">add</span>
                  </div>
                </div>
                <div class="friends-story">
                    <div class="story-cards">
                        <div class="sub">
                            <h2>Updated</h2>
                            <p>23 Minutes Ago</p>
                        </div>
                    </div>
                    <div class="story-cards1">
                         <div class="sub">
                            <h2>Updated</h2>
                            <p>22 Hours Ago</p>
                         </div>
                    </div>
                    <div class="story-cards2">
                         <div class="sub">
                            <h2>Updated</h2>
                            <p>3 Minutes Ago</p>
                         </div>
                    </div>
                    <div class="story-cards3">
                         <div class="sub">
                            <h2>Updated</h2>
                            <p>1 Hour Ago</p>
                         </div>
                    </div>
                    <div class="story-cards4">
                         <div class="sub">
                            <h2>Updated</h2>
                            <p>10 Hours Ago</p>
                         </div>
                    </div>
                    <div class="story-cards5">
                         <div class="sub">
                            <h2>Updated</h2>
                            <p>10 Hours Ago</p>
                         </div>
                    </div>
                    <div class="story-cards6">
                         <div class="sub">
                            <h2>Updated</h2>
                            <p>10 Hours Ago</p>
                         </div>
                    </div>
                  </div>
            </div>
            
            <!-- posts section -->
            <div class="posts">
              <div class="overflow-container">
                <?php // PUBLICACIONES DINÁMICAS 
                    if ($result->num_rows > 0): 
                        while($publicacion = $result->fetch_assoc()): 
                            $nombreCompleto = htmlspecialchars($publicacion['NombresDocente'].' '.$publicacion['ApellidosDocente']);
                            
                            $rutaBase = '/Proyecto SIAD/docentes/'; 
                            $fotoDocente = !empty($publicacion['Foto']) ? 
                                $rutaBase.htmlspecialchars($publicacion['Foto']) : 
                                '/Proyecto SIAD/img/contact2.jpg';
                    ?>
                <div class="friends-post">
                    <div class="user-about flex">
                        <div class="user-active">
                            <img src="<?php echo $fotoDocente; ?>" alt="Foto docente">
                            <div>
                                <h3><?php echo $nombreCompleto; ?></h3>
                                <p><?php echo date('d/m/Y ', strtotime($publicacion['fecha'])); ?></p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined"> more_horiz </span>
                    </div>
                    
                    <div class="user-post">
                        <h4><?php echo htmlspecialchars($publicacion['titulo']); ?></h4>
                        <br>
                        <p><?php echo nl2br(htmlspecialchars($publicacion['contenido'])); ?></p>
                        
                        <?php if (!empty($publicacion['imagen'])): ?>
                            <img src="../docentes/riesgos/archivos/<?php echo htmlspecialchars($publicacion['imagen']); ?>" alt="Imagen publicación">
                        <?php endif; ?>
                        
                        <?php if (!empty($publicacion['video'])): ?>
                            <video controls style="width:100% ">
                                <source src="../docentes/riesgos/archivos/<?php echo htmlspecialchars($publicacion['video']); ?>" type="video/mp4">
                            </video>
                        <?php endif; ?>
                        
                        <?php 
                        $video_url = $publicacion['enlace_youtube'];
                        $video_id = false;
                        if (!empty($video_url)) {
                            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $video_url, $matches);
                            $video_id = isset($matches[1]) ? $matches[1] : false;
                        }

                        if ($video_id): ?>
                            <iframe width="100%" height="380" 
                                    src="https://www.youtube.com/embed/<?php echo htmlspecialchars($video_id); ?>" 
                                    title="YouTube video player" 
                                    frameborder="0" 
                                    allowfullscreen>
                            </iframe>
                        <?php endif; ?>
                    </div>
                    
                    <div class="likes-comment">
                        <div class="flex items-center">
                            <div class="likes">
                                <span class="material-symbols-outlined"> favorite </span>
                                <span class="material-symbols-outlined"> thumb_up</span>
                            </div>
                            <span class="others">You & 0 others</span>
                        </div>
                        <div>
                            <p>0 Comment</p>
                        </div>
                    </div>
                    
                    <div class="comment-icons">
                        <div class="flex items-center">
                            <span class="material-symbols-outlined"> thumb_up</span>
                            <p>Like</p>
                        </div>
                        <div class="flex items-center">
                            <span class="material-symbols-outlined"> chat_bubble</span>
                            <p>Comment</p>
                        </div>
                        <div class="flex items-center">
                            <span class="material-symbols-outlined"> share</span>
                            <p>Share</p>
                        </div>
                    </div>
                    <br><br>
                </div>
                <?php 
                    endwhile;
                endif;
                $conexion->close();
                ?>
                
                <!-- PUBLICACIONES ESTÁTICAS ORIGINALES -->
                <div class="friends-post">
                  <div class="user-about flex">
                    <div class="user-active">
                      <img src="img/contact2.jpg" alt="">
                      <div>
                        <h3>Jane Smith</h3>
                        <p>30m ago .</p>
                      </div>
                    </div>
                    <span class="material-symbols-outlined"> more_horiz </span>
                  </div>
                  <div class="user-post">
                     <h4>Riesgos asociados con el uso de la tecnologia:</h4>
                     <br>
                    <p>Como podemos observar, los grandes avances de comunicación que ha propiciado la tecnología han traído también varios
                        aspectos sobre los que debemos tomar precauciones. En el mundo actual se producen importantes factores
                        de riesgo que deben ser conocidos y observados. De la misma forma, los centros educativos han de
                        tomar las medidas necesarias para garantizar la existencia de protocolos de actuación ante situaciones complicadas que
                        podrían darse en los mismos.</p>
                   <iframe width="100%" height="380" src="https://www.youtube.com/embed/W5zBqcyDFuk?si=oC6E9RAQYKTagg5o" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                  </div>
                  <div class="likes-comment">
                    <div class="flex items-center">
                      <div class="likes">
                        <span class="material-symbols-outlined"> favorite </span>
                        <span class="material-symbols-outlined"> thumb_up</span>
                      </div>
                      <span class="others">You & 5 others</span>
                    </div>
                    <div>
                      <p>0 Comment</p>
                    </div>
                  </div>
                  <div class="comment-icons">
                    <div class="flex items-center">
                      <span class="material-symbols-outlined"> thumb_up</span>
                      <p>Like</p>
                    </div>
                    <div class="flex items-center">
                      <span class="material-symbols-outlined"> chat_bubble</span>
                      <p>Comment</p>
                    </div>
                    <div class="flex items-center">
                      <span class="material-symbols-outlined"> share</span>
                      <p>Share</p>
                    </div>
                  </div>
                  <br><br>
                </div>
                <div class="friends-post">
                  <div class="user-about flex">
                    <div class="user-active">
                      <img src="img/foto.jpg" alt="">
                      <div>
                        <h3>Carlos Smith</h3>
                        <p>37m ago .</p>
                      </div>
                    </div>
                    <span class="material-symbols-outlined"> more_horiz </span>
                  </div>
                  <div class="user-post">
                    <h4>Sexting:</h4>
                    <br>
                    <p>El sexting se está convirtiendo en una práctica extendida entre los adolescentes en la cual, sin darle
                          excesiva importancia, envían textos, imágenes o vídeos con contenido erótico realizados por ellos
                          mismos.
                          A pesar de que pueda realizarse por llamar la atención, mandar una prueba de afecto o una broma, estas
                          imágenes pueden ser más tarde usadas para acosar o extorsionar. Este hecho se conoce como sextorsión.
                          Muchos adolescentes se ven empujados a hacer sexting por la presión de sus parejas, para impresionar o
                          reforzar su autoestima ante los comentarios positivos que puedan recibir y, en general, se observa que no toman
                          consciencia de las consecuencias que conllevan las acciones que realizan.
                          Dichas consecuencias pueden ir desde la humillación social hasta la falta de autoestima derivada de la presión
                          colectiva. Esto, además, suele ir acompañado de un sentimiento de indefensión o, incluso, de culpa.</p>
                    <img src="img/historia8.jpg" alt="">
                  </div>
                  <div class="likes-comment">
                    <div class="flex items-center">
                      <div class="likes">
                        <span class="material-symbols-outlined"> favorite </span>
                        <span class="material-symbols-outlined"> thumb_up</span>
                      </div>
                      <span class="others">You & 4 others</span>
                    </div>
                    <div>
                      <p>0 Comment</p>
                    </div>
                  </div>
                  <div class="comment-icons">
                    <div class="flex items-center">
                      <span class="material-symbols-outlined"> thumb_up</span>
                      <p>Like</p>
                    </div>
                    <div class="flex items-center">
                      <span class="material-symbols-outlined"> chat_bubble</span>
                      <p>Comment</p>
                    </div>
                    <div class="flex items-center">
                      <span class="material-symbols-outlined"> share</span>
                      <p>Share</p>
                    </div>
                  </div>
                  <br><br>
                </div>
                
                <div class="friends-post">
                  <div class="user-about flex">
                    <div class="user-active">
                      <img src="img/historia7.jpg" alt="">
                      <div>
                        <h3>Sandra Durán</h3>
                        <p>20m ago .</p>
                      </div>
                    </div>
                    <span class="material-symbols-outlined"> more_horiz </span>
                  </div>
                  <div class="user-post">
                    <h4>Grooming:</h4>
                    <br>
                    <p>El grooming es un ciberacoso llevado a cabo por un adulto sobre un menor y que puede derivar en un
                        abuso sexual. Las acciones usuales implican convencer al menor para que le facilite imágenes pornográficas
                        en las que aparezca dicho menor, estableciéndose una fase de búsqueda de confianza. Posteriormente, dichas
                        imágenes pueden ser utilizadas para extorsionar y amenazar al menor, pidiéndole cada vez más imágenes con la
                        amenaza de difundirlas en caso de que no siga facilitándolas. Estas acciones pueden derivar también en que el
                        abusador intente concertar una cita con el menor utilizando las mismas estrategias.</p>
                    <h4>Prevención del grooming:</h4> 
                      <p>Una de las cuestiones que puede realizarse desde los centros educativos es
                          establecer sistemas anónimos y seguros de denuncia de casos. Esta medida, que puede ser también positiva
                          ante casos de sexting, busca a aquellas personas (normalmente amigos de la víctima) que pueden atreverse a
                          denunciar el hecho de forma anónima.
                          Es también importante que estos temas sean tratados buscando la colaboración de especialistas en los
                          numerosos programas sobre riesgos de la red que se llevan a cabo en colegios e institutos. Es necesario que
                          los estudiantes tomen consciencia de los riesgos que tienen las prácticas online, dándoles también a las
                          familias información al respecto.</p>
                      <h4>¿Qué hacer ante un caso de grooming?</h4>
                      <p>Hay acciones inmediatas como revisar el equipo en busca de
                          malware, modificar las contraseñas de acceso a los diferentes perfiles o guardar todas las pruebas que se
                          tengan del caso. Ante todo, lo más importante es denunciar el acoso para que se proteja al menor cuanto
                          antes, siendo necesario que dicha denuncia sea interpuesta por los padres. Si el docente ha detectado el
                          caso y no se toman medidas por parte de la familia, deberemos ponerlo en conocimiento de las autoridades,
                          procurando en todo momento salvaguardar la seguridad del menor.
                      </p>
                    <img src="img/historia9.jpg" alt="">
                  </div>
                  <div class="likes-comment">
                    <div class="flex items-center">
                      <div class="likes">
                        <span class="material-symbols-outlined"> favorite </span>
                        <span class="material-symbols-outlined"> thumb_up</span>
                      </div>
                      <span class="others">You & 5 others</span>
                    </div>
                    <div>
                      <p>0 Comment</p>
                    </div>
                  </div>
                  <div class="comment-icons">
                    <div class="flex items-center">
                      <span class="material-symbols-outlined"> thumb_up</span>
                      <p>Like</p>
                    </div>
                    <div class="flex items-center">
                      <span class="material-symbols-outlined"> chat_bubble</span>
                      <p>Comment</p>
                    </div>
                    <div class="flex items-center">
                      <span class="material-symbols-outlined"> share</span>
                      <p>Share</p>
                    </div>
                  </div>
                  <br><br>
                </div>
              </div>
            </div>
          
          <!-- MENÚ DE ICONOS  -->
                <div class="menu">
                  <div class="menu-icons">
                    <a href="/proyecto SIAD/riesgos/riesgos.php" title="Riesgos">
                      <span class="material-symbols-outlined">warning</span>
                    </a>
                    <a href="/proyecto SIAD/riesgos/about.html" title="Ciber">
                      <span class="material-symbols-outlined">shield_person</span>
                    </a>
                    <a href="/proyecto SIAD/riesgos/ciber.html" title="Prácticas">
                      <span class="material-symbols-outlined">security</span>
                    </a>
                    <a href="/proyecto SIAD/ayuda.php" title="Ayuda">
                      <span class="material-symbols-outlined">support_agent</span>
                    </a>
                    <a href="/proyecto SIAD/login.php" title="API">
                      <span class="material-symbols-outlined">vpn_key</span>
                    </a>
                  </div>
                </div>
                
         </div>

        <!-- right section -->
          <div class="right">
            <div class="user">
              <span class="material-symbols-outlined user-icon"> apps</span>
              <span class="material-symbols-outlined user-icon">mark_email_unread</span>
              <span class="material-symbols-outlined user-icon">notifications</span>
              <a href="/proyecto SIAD/login.php">
                  <img src="img/foto1.jpg" alt="Descripción de la imagen" />
              </a>
            </div>
            <div class="right-second">
              <h5 class="heading">Your Pages</h5>
              <div class="flex card-flex">
                <div class="flex individual">
                  <div class="figma"></div>
                  <div>
                    <h3>Figma</h3>
                    <p>@Figmadesign</p>
                  </div>
                </div>
                <span class="material-symbols-outlined user-icon">volume_down_alt</span>
              </div>
            </div>
            <div class="right-third">
              <h4>Birthdays</h4>
              <div class="birthday-img"></div>
              <div class="peoples flex">
                <p>
                  Mbong elvis and 2 others <br />
                  Have Birthdays today
                </p>
                <div class="birthday-people">
                  <img src="img/team-member-opt-1.jpg" alt="" />
                  <img src="img/team-member-opt-6.jpg" alt="" />
                  <img src="img/woman1.jpg" alt="" />
                  <img src="img/images/woman2.jpg" alt="" />
                </div>
              </div>
            </div>
            <div class="right-fourth">
              <div class="contacts flex">
                <h3>Contacts</h3>
                <div class="flex">
                  <span class="material-symbols-outlined"> videocam</span>
                  <span class="material-symbols-outlined"> search</span>
                  <span class="material-symbols-outlined"> settings</span>
                </div>
              </div>
              <div class="contact-container">
                <div class="contact-info">
                <img src="img/contact1.jpg" alt="">
                <p>Andres Fisher</p>
              </div>
              <div class="contact-info">
                <img src="img/contact2.jpg" alt="">
                <p>Lisa Bright</p>
              </div>
              <div class="contact-info">
                <img src="img/contact3.jpg" alt="">
                <p>Carlos Brown</p>
              </div>
              <div class="contact-info">
                <img src="img/contact4.jpg" alt="">
                <p>Vanessa Eyoung</p>
              </div>
              <div class="contact-info">
                <img src="img/contact5.jpg" alt="">
                <p>Tom M.</p>
              </div>
              <div class="contact-info">
                <img src="img/status4.jpg" alt="">
                <p>Andrés Carreño.</p>
              </div>
              <div class="contact-info">
                <img src="img/status3.jpg" alt="">
                <p>Camilo Andrés.</p>
              </div>
              <div class="contact-info">
                <img src="img/status5.png" alt="">
                <p>Alexandra Ferreira.</p>
              </div>
              <div class="contact-info">
                <img src="img/status1.jpg" alt="">
                <p>Gustavo Bolivar.</p>
              </div>
              <div class="contact-info">
                <img src="img/status2.jpg" alt="">
                <p>Alejandro Caceres.</p>
              </div>
              <div class="contact-info">
                <img src="img/contact5.jpg" alt="">
                <p>Sandra Durán.</p>
              </div>
              <div class="contact-info">
                <img src="img/contact5.jpg" alt="">
                <p>Mariangel Carreño.</p>
              </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

   <script id="embedai" src="https://embedai.thesamur.ai/embedai.js" data-id="ciberboot-lcvh0whk"></script>
    <script src="js/script1.js"></script>
    <script>
      document.getElementById("contacto").onclick = () => window.location.href = "/proyecto SIAD/contacto.php";
      document.getElementById("galerias").onclick = () => window.location.href = "/proyecto SIAD/galerias.php";
      document.getElementById("ayuda").onclick = () => window.location.href = "/proyecto SIAD/ayuda.php";
      document.getElementById("login").onclick = () => window.location.href = "/proyecto SIAD/login.php";
      document.getElementById("vermas").onclick = () => window.location.href = "#";
      
      document.querySelectorAll('.card1').forEach(function(card) {
        card.style.cursor = 'pointer';
        card.addEventListener('click', function() {
          const url = card.getAttribute('data-url');
          if (url) {
            window.open(url, '_blank');
          }
        });
      });
      
      // Ajuste dinámico del escalado
      function adjustScale() {
        const container = document.querySelector('.container');
        if (window.innerWidth < 992) {
          const scale = Math.min(0.95, 0.8 + (window.innerWidth / 992 * 0.15));
          container.style.transform = 'scale(' + scale + ')';
          container.style.width = (100 / scale) + '%';
        } else {
          container.style.transform = '';
          container.style.width = '';
        }
      }
      
      // Ejecutar al cargar y al redimensionar
      window.addEventListener('load', adjustScale);
      window.addEventListener('resize', adjustScale);
    </script>

    
  </body>
</html>