<?php
session_start();
include '../admin/conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 4) {
        $user = $_SESSION['NombreUsuario'];
        $codigo = $_SESSION["Codigo"];

        $consulta = $conexion->query("SELECT Foto FROM directivos WHERE idDirectivo = $codigo");
        $foto = ($fila = $consulta->fetch_array()) ? $fila['Foto'] : '';

        $consulta2 = $conexion->query("SELECT CONCAT(NombresDirectivo, ' ', ApellidosDirectivo) AS Directivo FROM directivos WHERE idDirectivo = $codigo");
        $directivo = ($fila2 = $consulta2->fetch_array()) ? $fila2['Directivo'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>ITST Directivos</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../imagenes/Logo_ITST.png" type="image/x-icon">
</head>
<body>
<?php include('menu_inicio_directivo.php'); ?>
<br><br><br>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="col-md-3"><img src="../" width="80" height="80" class="img-responsive"></div>
            <div class="col-md-6">
                <img src="../imagenes/Directivos.png" class="img-responsive">
            </div>
            <div class="col-md-3">
                <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                <h5><i class="fa fa-circle" style="color:green;"></i> <b>Online:</b> <?php echo $user ?></h5>
            </div>
        </div>
        <div class="col-lg-12">
            <ol class="breadcrumb">
                <li><a href="../index.php">Inicio</a></li>
                <li class="active">Directivos</li>
            </ol>
        </div>

        <!-- Sidebar -->
        <?php include('menu_directivo.php'); ?>

        <!-- Main content -->
        <div class="col-md-9">
            <h3>Directivo conectado: <b style="color:green;"><?php echo $directivo; ?></b></h3>
            <p>En esta sección del sistema usted podrá mirar las estadísticas de los alumnos.</p>

            <div class="row">
                <!-- Tarjetas de estadísticas existentes -->
                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-default text-center">
                        <div class="panel-heading">
                            <img src="../imagenes/docente1.png" class="img-responsive">
                        </div>
                        <div class="panel-body">
                            <h4>Promedio De Calificaciones Por Asignatura</h4>
                            <a href="/Proyecto SIAD/directivos/promedio_PorAsignatura.php" class="btn btn-primary">
                                <i class="glyphicon glyphicon-download"></i> Entrar
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-default text-center">
                        <div class="panel-heading">
                            <img src="../imagenes/docente2.png" class="img-responsive">
                        </div>
                        <div class="panel-body">
                            <h4>Promedio General De Estudiantes Por Grados</h4>
                            <a href="/Proyecto SIAD/directivos/promedio_general.php" class="btn btn-primary">
                                <i class="glyphicon glyphicon-download"></i> Entrar
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-default text-center">
                        <div class="panel-heading">
                            <img src="images/tareas.png" class="img-responsive">
                        </div>
                        <div class="panel-body">
                            <h4>Promedio Tareas Asignadas y Entregadas</h4>
                            <a href="/Proyecto SIAD/directivos/promedio_Asignadas_Entregadas.php" class="btn btn-primary">
                                <i class="glyphicon glyphicon-download"></i> Entrar
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-default text-center">
                        <div class="panel-heading">
                            <img src="../imagenes/docente3.png" class="img-responsive">
                        </div>
                        <div class="panel-body">
                            <h4>Promedio Cumplimiento Del Docente</h4>
                            <a href="/Proyecto SIAD/directivos/cumplimiento_Docente.php" class="btn btn-primary">
                                <i class="glyphicon glyphicon-download"></i> Entrar
                            </a>
                        </div>
                    </div>
                </div>

                <!-- NUEVA OPCIÓN CON MODAL -->
                <div class="col-md-3 col-sm-6">
                    <div class="panel panel-default text-center">
                        <div class="panel-heading">
                            <img src="../imagenes/material-didactico.png" class="img-responsive">
                        </div>
                        <div class="panel-body">
                            <h4>Estado Socioemocional por Grupo</h4>
                            <button class="btn btn-primary" data-toggle="modal" data-target="#modalGrupo">
                                <i class="glyphicon glyphicon-eye-open"></i> Evaluar
                            </button>
                        </div>
                    </div>
                </div>
             
                 <div class="col-md-3 col-sm-6">
                    <div class="panel panel-default text-center">
                        <div class="panel-heading">
                            <img src="../imagenes/publico.png" class="img-responsive">
                        </div>
                        <div class="panel-body">
                            <h4>Promedio Estadisticas Bienestar Emocional</h4>
                            <a href="/Proyecto SIAD/directivos/estadisticas_bienestar.php" class="btn btn-primary">
                                <i class="glyphicon glyphicon-download"></i> Entrar
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal Selección de Grupos con Preguntas -->
<div class="modal fade" id="modalGrupo" tabindex="-1" role="dialog" aria-labelledby="modalGrupoLabel">
  <div class="modal-dialog" role="document">
    <form action="enviar_encuesta_grupos.php" method="POST">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="modalGrupoLabel">Enviar Encuesta Socioemocional</h4>
        </div>
        <div class="modal-body">

          <h5><strong>Seleccionar grupo(s):</strong></h5>
          <label><input type="checkbox" id="seleccionarTodos"> Seleccionar todos</label>
          <hr>
          <div style="max-height: 200px; overflow-y: auto;">
            <?php
              $grupos = mysqli_query($conexion, "SELECT idGrupo, NombreGrupo FROM grupos");
              while ($g = mysqli_fetch_assoc($grupos)) {
                  echo '<div><label><input type="checkbox" name="grupos[]" value="'.$g['idGrupo'].'"> '.$g['NombreGrupo'].'</label></div>';
              }
            ?>
          </div>

          <hr>
          <h5><strong>Preguntas que se enviarán a los estudiantes:</strong></h5>
          <ul>
            <li>¿Cómo te sientes emocionalmente hoy? (Bien / Regular / Mal)</li>
            <li>¿Has recibido acoso escolar? (Sí / No / No sabe)</li>
            <li>¿Cuentas con una red de apoyo? (Sí / No / No sabe)</li>
            <li>Comentarios adicionales (opcional)</li>
          </ul>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Enviar Encuesta</button>
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Script para seleccionar todos -->
<script>
document.getElementById('seleccionarTodos').addEventListener('change', function() {
  const checkboxes = document.querySelectorAll('input[name="grupos[]"]');
  for (const checkbox of checkboxes) {
    checkbox.checked = this.checked;
  }
});
</script>
<!-- Scripts -->
<script src="../js/jquery.js"></script>
<script src="../js/bootstrap.min.js"></script>


<?php include('../includes/footer.php'); ?>
</body>
</html>

<?php
    } else {
        echo '<script> alert("No tienes los permisos para acceder a esta página.");</script>';
        echo '<script> window.location="../login.php"; </script>';
    }
} else {
    echo '<script> window.location="../login.php"; </script>';
}
?>
