<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>ITST Contacto</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/modern-business.css" rel="stylesheet">
    <link href="font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <link rel="shortcut icon" href="imagenes/Logo_ITST.png" type="image/x-icon">

    <script type="text/javascript" src="fancybox/jquery.mousewheel-3.0.4.pack.js"></script>
      <script type="text/javascript" src="fancybox/jquery.fancybox-1.3.4.js"></script>
    <link rel="stylesheet" type="text/css" href="fancybox/jquery.fancybox-1.3.4.css"/>
    <link rel="stylesheet" type="text/css" href="fancybox/jquery.fancybox.css"/>

    <script type="text/javascript" src="fancybox/jquery.easing-1.3.pack.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">


</head>

<body>

<?php include('includes/menuPublico.php') ?>
    <!-- Page Content -->
    <div class="container">

        <!-- Page Heading/Breadcrumbs -->
      <div class="row">
        <br><br><br>
            <div class="col-lg-12">
                <h1 class="page-header">Contacto
                </h1>
                <ol class="breadcrumb">
                    <li><a href="index.php">Inicio</a>
                    </li>
                    <li class="active">Contacto</li>
                </ol>
            </div>
        </div>
        <!-- /.row -->

           <!-- Content Row -->
        <div class="row">
            <!-- Map Column -->
            <div class="col-md-8">
             <div class="map-container-glow">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1980.8121190245363!2d-73.267984!3d6.815475!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e683355bb2b9a8d%3A0x1d5ad692d5edd631!2sInstituto%20T%C3%A9cnico%20Santo%20Tomas!5e0!3m2!1ses-419!2sco!4v1746560184781!5m2!1ses-419!2sco" 
                    width="100%" height="400px" style="border:0;" allowfullscreen="" 
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
            </div>

            <!-- Contact Details Column -->
            <div class="col-md-4">
                <h3>Detalles de Contacto</h3>
                <p>
                    Zapatoca<br>Colombia<br>
                </p>
                <p>
                Sede A- Juan Bosco
                Dirección: Carrera 8 N° 19 – 34 - Barrio La Merced.
                </p>
                <p>
                Sede B - Juan XXIII
                Dirección: Carrera 11 N° 13 – 01 - Barrio Las Flores.
                </p>
                <p>
                sede D - La Fuente
                Dirección: Calle 4A -12 Sector Marco Fidel - Corregimiento La Fuente.
                </p>
                <p><i class="fa fa-phone"></i> 
                    <abbr title="Phone">Telefono</abbr>: 3125776438 - 3173176187</p>
                <p><i class="fa fa-envelope-o"></i> 
                    <abbr title="Email">Email</abbr>: <a href="#"> itstzapatoca@hotmail.com</a>
                </p>
                <p><i class="fa fa-clock-o"></i> 
                    <abbr title="Hours">Horario</abbr>:  Lunes a Jueves de 6:30 am a 4:00 pm.
                    Viernes de 6:30 am a 12:00 m.</p>
                <ul class="list-unstyled list-inline list-social-icons">
                    <li>
                        <a href="#"><i class="fa fa-facebook-square fa-2x" style="color:#286090"></i></a>
                    </li>
                    <li>
                        <a href="#"><i class="fa fa-linkedin-square fa-2x"></i></a>
                    </li>
                    <li>
                        <a href="#"><i class="fa fa-twitter-square fa-2x" style="color:#26a1ab"></i></a>
                    </li>
                    <li>
                        <a href="#"><i class="fa fa-google-plus-square fa-2x" style="color:#e12330;"></i></a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- /.row -->
        <br><br><br>
        <div class="row">
    <div class="col-md-8 futuristic-form">
        <h3>Envianos un Mensaje</h3>
        <form action="includes/validar_mensaje.php" method="post">
            <div class="control-group form-group">
                <div class="controls">
                    <label>Nombre Completo:</label>
                    <input type="text" class="form-control" name="nombre" required="true">
                    <p class="help-block"></p>
                </div>
            </div>
            <div class="control-group form-group">
                <div class="controls">
                    <label>Correo Electronico:</label>
                    <input type="email" class="form-control" name="email" required="true">
                </div>
            </div>
            <div class="control-group form-group">
                <div class="controls">
                    <label>Mensaje:</label>
                    <textarea rows="5" cols="100" class="form-control" name="mensaje" style="resize:none"></textarea>
                </div>
            </div>
            <div id="success"></div>
            <!-- For success/fail messages -->
            <button type="submit" class="btn btn-primary">Enviar Mensaje</button>
        </form>
    </div>
</div>

<hr>
</div>

  <?php
    include('includes/footer.php');
 ?>
</body>

</html>

<style>
    

    .futuristic-form {
        background: linear-gradient(to right, rgba(244, 248, 250, 0.41), rgba(169, 171, 171, 0.15), rgba(218, 222, 223, 0.17));
        color: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(179, 170, 170, 0.3);
        transition: all 0.4s ease-in-out;
        animation: fadeInUp 1s ease-in-out both;
    }

    @keyframes fadeInUp {
        from {
            transform: translateY(50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .futuristic-form h3 {
        font-family: 'Orbitron', sans-serif;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 25px;
        color: rgba(15, 46, 46, 0.4);
    }

    .futuristic-form label {
        font-weight: 600;
        color: rgb(15, 18, 18);
    }

    .futuristic-form .form-control {
        background-color: rgba(105, 95, 95, 0.05);
        border: none;
        border-bottom: 2px solid rgba(35, 36, 37, 0.35);
        border-radius: 8px;
        color: #000;
        padding: 10px;
        transition: all 0.3s ease;
        perspective: 1000px;
    }

    .futuristic-form .form-control:focus {
        border-bottom: 2px solid rgba(85, 87, 84, 0.8);
        background-color: rgba(255, 255, 255, 0.1);
        box-shadow: 0 0 12px rgba(113, 120, 112, 0.43), 0 0 20px rgba(0, 255, 255, 0.1);
        transform: scale(1.02) translateZ(5px);
    }

   @keyframes pulseGlow {
    0%, 100% {
        box-shadow: 0 0 10px rgba(90, 113, 113, 0.1), 0 0 20px rgba(95, 105, 105, 0.3);
    }
    50% {
        box-shadow: 0 0 20px rgba(93, 99, 99, 0.7), 0 0 40px rgba(62, 75, 75, 0.33);
    }
}

.futuristic-form .btn-primary {
    background: rgba(19, 19, 20, 0.14);
    border: none;
    color: #000;
    padding: 10px 25px;
    border-radius: 8px;
    font-weight: bold;
    letter-spacing: 1px;
    transition: background 0.3s ease;
    animation: pulseGlow 2s infinite;
}

.futuristic-form .btn-primary:hover {
    background: rgba(142, 154, 140, 0.25);
    color: #000;
    box-shadow: 0 0 15px rgba(45, 48, 48, 0.23);
}

.map-container-glow {
    border-radius: 15px;
    padding: 5px;
    background: #111;
    position: relative;
    overflow: hidden;
    animation: flickerBorder 4s infinite alternate;
    box-shadow: 0 0 25px rgba(0, 255, 255, 0.3);
}

.map-container-glow::before {
    content: '';
    position: absolute;
    top: -5px;
    left: -5px;
    right: -5px;
    bottom: -5px;
    z-index: 1;
    border-radius: 15px;
    background: linear-gradient(45deg, rgba(0, 255, 255, 0.5), rgba(255, 255, 255, 0.2), rgba(0, 255, 255, 0.5));
    background-size: 400% 400%;
    animation: glowingBorder 6s ease-in-out infinite;
    pointer-events: none;
}

@keyframes glowingBorder {
    0% {
        background-position: 0% 50%;
        opacity: 0.6;
    }
    50% {
        background-position: 100% 50%;
        opacity: 1;
    }
    100% {
        background-position: 0% 50%;
        opacity: 0.6;
    }
}

@keyframes flickerBorder {
    0%, 100% { box-shadow: 0 0 15px rgba(0, 255, 255, 0.3); }
    50% { box-shadow: 0 0 25px rgba(0, 255, 255, 0.7); }
}

</style>


