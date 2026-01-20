<?php
session_start();
include '../admin/conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
     if ($_SESSION["NivelUsuario"] == 4) {
            $user = $_SESSION['NombreUsuario'];
            $codigo = $_SESSION["Codigo"];

                $consulta = $conexion->query("SELECT Foto FROM directivos WHERE idDirectivo = $codigo");
                  
                 while ($filas = $consulta->fetch_array()) {
                         $foto=$filas['Foto'];                           
                 }

                 $consulta2 = $conexion->query("SELECT CONCAT(NombresDirectivo, ' ', ApellidosDirectivo) AS Directivo FROM directivos WHERE idDirectivo = $codigo");

                 while ($filas2 = $consulta2->fetch_array()) {
                         $directivo=$filas2['Directivo'];                           
                 }
        ?>

<!DOCTYPE html>
<html lang="en">   

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>ITST Directivos</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link rel="shortcut icon" href="../imagenes/Logo_ITST.png" type="image/x-icon">
    <style>
        .mensaje-box {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
        }
        .mensaje-header {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .mensaje-remitente {
            font-weight: bold;
            color: #337ab7;
        }
        .mensaje-fecha {
            color: #777;
            font-size: 0.9em;
        }
        .btn-responder {
            margin-top: 10px;
        }
        .form-respuesta {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background-color: #f0f0f0;
            border-radius: 5px;
        }
        /* Estilos para mensajes respondidos (NUEVO) */
        .mensaje-box.respondido {
            border-left: 4px solid #28a745;
            background-color: #f8fff8;
        }
        
        .badge-respuesta {
            background-color: #28a745;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            float: right;
            margin-left: 10px;
        }
        
        .badge-respuesta i {
            margin-right: 3px;
        }
    </style>
</head>

<body>
<?php
include ('menu_inicio_directivo.php');
 ?>
<br>
    <!-- Page Content -->
    <div class="container">

        <!-- Page Heading/Breadcrumbs -->
        <br><br><br>
            <div class="row">
            <div class="col-lg-12">
            <div class="col-md-3"><img src="../" width="80" height="80" class="img-responsive"></div>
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
                    <li><a href="/Proyecto SIAD/directivos/directivos.php">Directivos</a></li>
                    <li class="active">Mensajes</li>
                </ol>
            </div>
        
            <?php
            include ('menu_directivo.php');
            ?>
            
            <div class="col-md-9">
            <h3>Directivo conectado : <b style="color:green;"><?php echo isset($directivo) ? $directivo : ''; ?></b></h3>

            <br>
                <h4>Mensajes Recibidos</h4>

               <?php
// Tu consulta SQL debe incluir el conteo de respuestas (AGREGA ESTO):
$query_mensajes = "SELECT m.*, 
                  (SELECT COUNT(*) FROM respuestas_mensajes WHERE idMensaje = m.idMensaje) as tiene_respuesta
                  FROM mensajes m
                  ORDER BY m.FechaEnvio DESC";
$result_mensajes = $conexion->query($query_mensajes);

if($result_mensajes->num_rows > 0) {
    while($mensaje = $result_mensajes->fetch_assoc()) {
        // Añadimos la clase condicional y el badge (NUEVO)
        $clase_respuesta = $mensaje['tiene_respuesta'] > 0 ? 'respondido' : '';
        echo '<div class="mensaje-box '.$clase_respuesta.'" id="mensaje-'.$mensaje['idMensaje'].'">';
        
        // Añadimos el badge si tiene respuesta (NUEVO)
        if($mensaje['tiene_respuesta'] > 0) {
            echo '<span class="badge-respuesta"><i class="fa fa-check-circle"></i> Respondido</span>';
        }
        
        // Esto es lo que ya tenías (MANTENIDO SIN CAMBIOS)
        echo '<div class="mensaje-header">';
        echo '<span class="mensaje-remitente">De: '.htmlspecialchars($mensaje['Remitente']).' ('.htmlspecialchars($mensaje['correo']).')</span>';
        echo '<span class="pull-right mensaje-fecha">'.date('d/m/Y H:i', strtotime($mensaje['FechaEnvio'])).'</span>';
        echo '</div>';
        echo '<div class="mensaje-contenido">';
        echo nl2br(htmlspecialchars($mensaje['Mensaje']));
        echo '</div>';
        
        // Botón para responder (MANTENIDO)
        echo '<button class="btn btn-primary btn-responder" onclick="mostrarFormRespuesta('.$mensaje['idMensaje'].')">';
        echo '<i class="fa fa-reply"></i> Responder';
        echo '</button>';
        
        // Formulario de respuesta (MANTENIDO)
        echo '<div class="form-respuesta" id="form-respuesta-'.$mensaje['idMensaje'].'">';
        echo '<form action="enviar_respuesta.php" method="post">';
        echo '<input type="hidden" name="idMensaje" value="'.$mensaje['idMensaje'].'">';
        echo '<input type="hidden" name="correo_destino" value="'.htmlspecialchars($mensaje['correo']).'">';
        echo '<input type="hidden" name="remitente_original" value="'.htmlspecialchars($mensaje['Remitente']).'">';
        
        echo '<div class="form-group">';
        echo '<label>Correo institucional (responder desde):</label>';
        echo '<input type="email" name="correo_institucional" class="form-control" value="notificaciones@itst.edu.co" required>';
        echo '</div>';

        echo '<div class="form-group">';
        echo '<label>Asunto:</label>';
        echo '<input type="text" name="asunto" class="form-control" value="RE: Mensaje del '.date('d/m/Y').'" required>';
        echo '</div>';
        
        echo '<div class="form-group">';
        echo '<label>Tu respuesta:</label>';
        echo '<textarea name="respuesta" class="form-control" rows="5" required></textarea>';
        echo '</div>';
        
        echo '<button type="submit" class="btn btn-success"><i class="fa fa-paper-plane"></i> Enviar respuesta</button>';
        echo '<button type="button" class="btn btn-default" onclick="ocultarFormRespuesta('.$mensaje['idMensaje'].')">Cancelar</button>';
        echo '</form>';
        echo '</div>';
        
        echo '</div>'; // Cierre de mensaje-box
    }
} else {
    echo '<div class="alert alert-info">No hay mensajes disponibles.</div>';
}

    ?>
            </div>
        </div>
     <hr>
</div>
 
    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script>
        function mostrarFormRespuesta(idMensaje) {
            // Oculta todos los formularios de respuesta primero
            document.querySelectorAll('.form-respuesta').forEach(function(form) {
                form.style.display = 'none';
            });
            
            // Muestra el formulario correspondiente
            document.getElementById('form-respuesta-'+idMensaje).style.display = 'block';
            
            // Desplaza la vista al formulario
            document.getElementById('mensaje-'+idMensaje).scrollIntoView({
                behavior: 'smooth'
            });
        }
        
        function ocultarFormRespuesta(idMensaje) {
            document.getElementById('form-respuesta-'+idMensaje).style.display = 'none';
        }
    </script>
    <?php
    include('../includes/footer.php');
    ?>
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

