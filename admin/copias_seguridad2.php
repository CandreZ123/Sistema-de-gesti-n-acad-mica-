<?php
session_start();
include 'conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
     if ($_SESSION["NivelUsuario"] == 1) {
            $user = $_SESSION['NombreUsuario'];
              $codigo = $_SESSION["Codigo"];

              $consulta=mysqli_query($conexion,"select Foto from usuarios where Codigo = $codigo");                  

                while($filas=mysqli_fetch_array($consulta)){
                         $foto=$filas['Foto'];                           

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
    <title>ITST Copia de Seguridad</title>
    <link rel="shortcut icon" href="../imagenes/Logo_ITST.png" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.js"></script>
    <script src="js/back-to-top.js"></script>
    <script src="../js/bootstrap.min.js"></script>

    <link href="css/sweetalert.css" rel="stylesheet">
    <script src="js/functions.js"></script>
    <script src="js/sweetalert.min.js"></script>

    
     <!-- Bootstrap CSS -->
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

</head>
<body>
           <?php
        include ('menuAdmin.php');
            ?>
       <br><br><br><br>
        <div class="container">
            <div class="row">
            <div class="col-lg-12">
            <div class="col-md-3"><img src="../imagenes/" width="80" height="80" class="img-responsive"></div>
             <div class="col-md-6">         
                <img src="../imagenes/Administrador.png" class="img-responsive">
             </div>
                <div class="col-md-3">
                    <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                    <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
                </div>  
             </div>
            <div class="col-lg-12">
                    <ol class="breadcrumb">
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="admin.php">Administrador</a></li>
                    <li class="active">Backup SIAD</li>
                </ol>
            </div>
        </div> 
        <!-- /.row -->
        <!-- Content Row -->
<?php //include('otros/menuAdministrador.php') ?>
        <div class="row">
            <!-- Content Column -->
            <div class="col-md-9">
                <div class="container">
   
      <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="btn-group pull-right">
            </div>
            <center><h4><b>Copias de Seguridad de la Base de Datos</b></h4></center>
        </div>
        <div class="panel-body">
        
         
           <?php
        include 'backup_SIAD/Connet.php';
    ?>
 <div class="row">
         <form action="backup_SIAD/Backup.php" method="post">
                  <!--Fin del Segundo Row !-->
                    <div class="col-md-4">
                       <center>
                        <img src="images/db.png">
                        <input type="submit" name="copia" value="Realizar Copia de Seguridad" class="btn btn-success">
                       </center>
                       </form>
                   </div>
                   <div class="col-md-6">
                       <center>
                        <img src="images/db2.png">
                            

      <form action="backup_SIAD/Restore.php" method="POST">
        <label>Selecciona un punto de restauración</label>
        <select name="restorePoint" class="form-control" required="true">
            <option value="" disabled="" selected="">Selecciona un punto de restauración</option>
            <?php
                // Asegúrate de que no se repita el directorio 'backup_SIAD'
                $ruta = BACKUP_PATH;  // Usa la ruta base sin duplicarla
                $ruta_completa = "backup_SIAD/" . $ruta;
                
                if(is_dir($ruta_completa)){
                    if($aux=opendir($ruta_completa)){
                        while(($archivo = readdir($aux)) !== false){
                            if($archivo != "." && $archivo != ".."){
                                $nombrearchivo = str_replace(".sql", "", $archivo);
                                $nombrearchivo = str_replace("-", ":", $nombrearchivo);
                                $ruta_completa_archivo = $ruta_completa . DIRECTORY_SEPARATOR . $archivo;
                                if(is_dir($ruta_completa_archivo)){
                                    // Si es directorio, no mostrarlo
                                } else {
                                    echo '<option value="' . $ruta_completa_archivo . '">' . $nombrearchivo . '</option>';
                                }
                            }
                        }
                        closedir($aux);
                    }
                } else {
                    echo $ruta_completa . " No es ruta válida";
                }
            ?>
        </select>
        <br>
        <button type="submit" class="btn btn-primary" >Restaurar</button>
    </form>                        </center>
                   </div> 
                 </form>             

        </div>
        <!-- Fin del Panel -->
      </div>
    </div>
    </div>
</div>
</div>
        <hr>
    </div>
    <?php
   // include('../includes/footer.php');
 ?>

  <!-- jQuery primero, después Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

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
