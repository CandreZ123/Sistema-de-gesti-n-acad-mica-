<?php
session_start();
if (isset($_SESSION["NivelUsuario"])) {
    echo "<script>
        alert('Ya hay una sesión activa. No tienes permiso para ingresar a otra sesión.');
    </script>";

    switch ($_SESSION["NivelUsuario"]) {
        case 1:
            echo "<script>window.location='admin/admin.php';</script>";
            exit;
        case 2:
            echo "<script>window.location='docentes/docentes.php';</script>";
            exit;
        case 3:
            echo "<script>window.location='estudiantes/estudiantes.php';</script>";
            exit;
        case 4:
            echo "<script>window.location='directivos/directivos.php';</script>";
            exit;
    }
}
?>

<!DOCTYPE html>

<html class="no-js">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ITST Iniciar Sesion</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <link rel="stylesheet" href="admin/css/bootstrap.css">
    <link rel="stylesheet" href="font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="shortcut icon" href="imagenes/Logo_ITST.png" type="image/x-icon">

      <script src="js/jquery.js"></script>
         <link href="admin/sweetalert/sweetalert.css" rel="stylesheet">
    <script src="admin/sweetalert/sweetalert.min.js"></script>
     <script src="admin/sweetalert/sweetalert-dev.js"></script>
      <script src="js/jquery.js"></script>
</head>
<body>

<section id="login-container" style="background-image: url('imagenes/4.jpg'); background-size: cover; background-position: center;">

        <div class="row">
            <div class="col-md-3" id="login-wrapper">
                <div class="panel panel-primary animated flipInY">
                    <div class="panel-heading">
                        <div  style="text-align: center;">
                            <h3 class="panel-title"> <i class="glyphicon glyphicon-off"></i> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Acceso al Sistema </h3>  
                        </div>       
                    </div>
                    <div class="panel-body">
                   <div style="text-align: center;">
                       <img src="imagenes/Logo_ITST.png" class="logo-neon">
                   </div>
                   <br> 
                           <div  style="text-align: center;">
                             <p style="font-weight: bold"> Introduce tus datos de acceso</p>   
                           </div>                   
                        <form class="form-horizontal" role="form" method="post" action="login/validar.php">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <input type="text" style="text-align: center;" class="form-control" name="usuario" placeholder="Introduce tu Email" required="true">
                                    <i class="fa fa-envelope"></i>
                                </div>
                            </div>
                            <div class="form-group">
                               <div class="col-md-12">
                                    <input type="password" style="text-align: center;" class="form-control" name="password" placeholder="Introduce tu Password" required="true">
                                    <i class="fa fa-lock"></i>
                                </div>
                            </div>
                            <center><h6 style="color:green;">Contacte al administrador para obtener sus credenciales de acceso</h6></center>
                            <div class="form-group">
                               <div class="col-md-12">
                                <br>
                               <center>
                                <input type="submit" name="Submit" value="Entrar"  class="btn btn-success" >
                                <a href="index.php" class="btn btn-danger">Salir</a>                             
                                 </center> 
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</body>

</html>

<style>


/* Efecto de levitación en la caja del login */
#login-wrapper {
    animation: levitar 3s infinite alternate ease-in-out;
}

/* Sombra intensa con pulso neón */
#login-wrapper .panel {
    box-shadow: 0px 0px 20px rgba(109, 11, 126, 0.9);
    border-radius: 10px;
    border: 2px solid rgba(162, 255, 0, 0.7);
    animation: pulso 2s infinite alternate;
}

/* Botones con animación de cambio de color y expansión */
.btn-success, .btn-danger {
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease-in-out;
    color: white;
}

.btn-success {
    background: linear-gradient(45deg,rgba(0, 255, 204, 0.38),rgba(67, 127, 167, 0.43));
    box-shadow: 0px 0px 15px rgba(25, 201, 201, 0.44);
    right: 5px;
}

.btn-danger {
    background: linear-gradient(45deg,rgba(230, 128, 128, 0.47),rgba(204, 0, 0, 0.44));
    box-shadow: 0px 0px 15px rgba(133, 62, 62, 0.46);
    left: 5px;
}

/* Efecto de brillo al pasar el cursor */
.btn-success:hover, .btn-danger:hover {
    transform: scale(1.1);
    box-shadow: 0px 0px 25px rgba(54, 50, 54, 0.62);
}


/* Efecto de resplandor de neón para el logo */
@keyframes glow {
    0% { filter: drop-shadow(0px 0px 5px rgba(204, 0, 255, 0.7)); }
    50% { filter: drop-shadow(0px 0px 20px rgb(0, 255, 225)); }
    100% { filter: drop-shadow(0px 0px 5px rgba(255, 0, 238, 0.7)); }
}



/* Aplicar efectos al logo */
.logo-neon {
    width: 170px; /* Ajusta el tamaño si es necesario */
    animation: glow 1.5s infinite alternate, float 3s ease-in-out infinite;
}



</style>