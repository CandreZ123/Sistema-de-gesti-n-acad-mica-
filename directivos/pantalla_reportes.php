
<?php
session_start();
include '../admin/conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
     if ($_SESSION["NivelUsuario"] == 4) {
            $user = $_SESSION['NombreUsuario'];
            $codigo = $_SESSION["Codigo"];

              $consulta=mysqli_query($conexion,"select Foto from directivos where idDirectivo = $codigo");                  
                while($filas=mysqli_fetch_array($consulta)){
                         $foto=$filas['Foto'];                           
                 }

                 $consulta2 = mysqli_query($conexion,"select concat (NombresDirectivo, ' ', ApellidosDirectivo) as Directivo from directivos where idDirectivo = $codigo"); 
                 while($filas2=mysqli_fetch_array($consulta2)){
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

    <title>ITST Reportes</title>
    <link rel="shortcut icon" href="../imagenes/favicon.ico" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
</head>

<body>
<?php
include ('menu_inicio_directivo.php');
 ?>
<br><br><br><br>
    <!-- Page Content -->
    <div class="container">

        <!-- Page Heading/Breadcrumbs -->
        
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
                    <li><a href="directivos.php">Directivos</a></li>
                    <li class="active">Reportes</li>
                </ol>
            </div>
        <!-- /.row -->

        <!-- Content Row -->
    
            <!-- Sidebar Column -->
            <?php
include ('menu_directivo.php');
 ?>
            <!-- Content Column -->
            <div class="col-md-9">
             <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="btn-group pull-right">
            </div>
            <center><h4><b>Reportes Disponibles</b></h4></center>
        </div>
        <div class="panel-body">


             <div class="row">
            <div class="col-md-4">
                <div class="media">
                    <div class="pull-left">
                        <span class="fa-stack fa-2x">
                              <img src="../imagenes/docentes.png" width="50" height="50">
                        </span> 
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Estudiantes</h4>
                        <p>Este reporte muestra los estudiantes de la institución.</p>
                        <a href="/Proyecto SIAD/directivos/reportes/Reporte_Estudiantes.php" class="btn btn-success" target="_blank">
                            <i class="fa fa-eye"></i> Ver Reporte
                        </a>
                    </div>

                </div>
                <div class="media">
                    <div class="pull-left">
                        <span class="fa-stack fa-2x">
                               <img src="../imagenes/docente4.png" width="50" height="50">
                        </span> 
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Docentes</h4>
                        <p>Este reporte muestra los docentes de la institución.</p>
                         <a href="/Proyecto SIAD/directivos/reportes/Reporte_Docentes.php" class="btn btn-success" target="_blank" ><i class="fa fa-eye"></i>  Ver Reporte</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="media">
                    <div class="pull-left">
                        <span class="fa-stack fa-2x">
                              <img src="../imagenes/docente3.png" width="50" height="50">
                        </span> 
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Grados y Grupos</h4>
                        <p>Este reporte muestra los grados y grupos que hay en la institución.</p>
                        <a href="/Proyecto SIAD/directivos/reportes/Reporte_Grados.php" class="btn btn-success" target="_blank" ><i class="fa fa-eye"></i>  Ver Reporte</a>
                    </div>
                </div>
                <div class="media">
                    <div class="pull-left">
                        <span class="fa-stack fa-2x">
                              <img src="../imagenes/docente1.png" width="50" height="50">
                        </span> 
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Asig por Grupos</h4>
                        <p>Este reporte muestra las asignaciones por cada grupo que hay en la institución.</p>
                         <a href="/Proyecto SIAD/directivos/reportes/Reporte_Asignaciones_Por_Grupo.php" class="btn btn-success" target="_blank"><i class="fa fa-eye"></i>  Ver Reporte</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="media">
                    <div class="pull-left">
                        <span class="fa-stack fa-2x">                   
                              <img src="images/tareas.png" width="50" height="50">                      
                        </span> 
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Horarios</h4>
                        <p>Este reporte muestra los horarios que hay en la institución.</p>
                        <a href="/Proyecto SIAD/directivos/reportes/Reporte_horarios_turnos.php" class="btn btn-success" target="_blank"><i class="fa fa-eye"></i>  Ver Reporte</a>
                    </div>
                </div>
                <div class="media">
                    <div class="pull-left">
                        <span class="fa-stack fa-2x">
                              <img src="../imagenes/docente1.png" width="50" height="50">
                        </span> 
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Docentes por grupo</h4>
                        <p>Este reporte muestra las asignaturas que ve cada grupo en la institución.</p>
                        
                     <button class="btn btn-success" data-toggle="modal" data-target="#modalAsignaturasPorGrupo">
                        <i class="fa fa-eye"></i> Ver Reporte
                    </button>
                    </div>
                </div>
            </div>

            <!-- Modal para Asignaturas por Grupo -->
            <div class="modal fade" id="modalAsignaturasPorGrupo" tabindex="-1" role="dialog" aria-labelledby="modalLabelAsignaturas" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabelAsignaturas">Asignaturas por Grupo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                
                <div class="modal-body">
                    <label for="grupoSelectAsignaturas">Selecciona un grupo:</label>
                   <select class="form-control" id="grupoSelectAsignaturas">
                        <option value="">-- Selecciona --</option>
                        <?php
                        $grupos = mysqli_query($conexion, "SELECT idGrupo, NombreGrupo FROM grupos ORDER BY NombreGrupo ASC");
                        while ($g = mysqli_fetch_assoc($grupos)) {
                            echo "<option value='{$g['idGrupo']}'>{$g['NombreGrupo']}</option>";
                        }
                        ?>
                  </select>

                    
                    <hr>
                    <div id="asignaturasContainer">
                        <p class="text-muted">Seleccione un grupo para ver sus asignaturas y docentes.</p>
                    </div>

                      
                        <a id="btnExportarPDF_Asignaturas" href="#" target="_blank" class="btn btn-primary mt-3" style="display: none;">
                        <i class="fa fa-file-pdf-o"></i> Exportar a PDF
                        </a>

                    </div> 

                    </div>
                </div>
                </div>

            <div class="col-md-4">
                <div class="media">
                    <div class="pull-left">
                        <span class="fa-stack fa-2x">                   
                              <img src="images/tareas.png" width="50" height="50">                      
                        </span> 
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Plan de estudio</h4>
                        <p>Este reporte muestra el plan de estudio que hay en la institución.</p>
                        <a href="/Proyecto SIAD/directivos/reportes/plan_de_estudio.php" class="btn btn-success" target="_blank"><i class="fa fa-eye"></i>  Ver Reporte</a>
                    </div>
                </div>
            
            <div class="media">
                    <div class="pull-left">
                        <span class="fa-stack fa-2x">
                              <img src="../imagenes/docente1.png" width="50" height="50">
                        </span> 
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Asignaturas</h4>
                        <p>Este reporte muestra las Asignaturas que hay en la institución.</p>
                         <a href="/Proyecto SIAD/directivos/reportes//Reporte_Asignaturas.php" class="btn btn-success" target="_blank"><i class="fa fa-eye"></i>  Ver Reporte</a>
                    </div>
                </div>
          </div>
          <div class="col-md-4">
                <div class="media">
                    <div class="pull-left">
                        <span class="fa-stack fa-2x">                   
                              <img src="images/tareas.png" width="50" height="50">                      
                        </span> 
                    </div>
                    <div class="media-body">
                        <h4 class="media-heading">Asignaciones</h4>
                        <p>Este reporte muestra las asignaciones de asignaturas a docentes.</p>
                        <a href="/Proyecto SIAD/directivos/reportes/Reporte_Asignaciones.php" class="btn btn-success" target="_blank"><i class="fa fa-eye"></i>  Ver Reporte</a>
                    </div>
            </div>
               </div>
                <div class="col-md-4">
                <div class="media">
                    <div class="pull-left">
                        <span class="fa-stack fa-2x">
                              <img src="../imagenes/docente1.png" width="50" height="50">
                        </span> 
                    </div>
                   <div class="media-body">
                    <h4 class="media-heading">Estudiantes por grupos</h4>
                    <p>Este reporte muestra los estudiantes por grupos que hay en la institución.</p>
                    <!-- Botón que abre el modal -->
                    <button class="btn btn-success" data-toggle="modal" data-target="#modalGrupos">
                        <i class="fa fa-eye"></i> Ver Reporte
                    </button>
                    </div>
                </div>
             </div>

             <!-- Modal Grupos-->

                <div class="modal fade" id="modalGrupos" tabindex="-1" role="dialog" aria-labelledby="modalGruposLabel">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title" id="modalGruposLabel">Estudiantes por Grupo</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        <form>
                        <div class="form-group">
                            <label for="grupoSelect">Selecciona un grupo:</label>
                            <select class="form-control" id="grupoSelect" onchange="mostrarEstudiantes(this.value)">
                            <option value="">-- Elige un grupo --</option>
                            <?php
                            include '../admin/conexion.php';
                            $grupos = $conexion->query("SELECT idGrupo, NombreGrupo FROM grupos ORDER BY NombreGrupo");
                            while ($grupo = $grupos->fetch_assoc()) {
                                echo '<option value="' . $grupo['idGrupo'] . '">' . htmlspecialchars($grupo['NombreGrupo']) . '</option>';
                            }
                            ?>
                            </select>
                        </div>
                        </form>

                        <div id="listaEstudiantes" class="mt-3">
                        <p class="text-muted">Seleccione un grupo para ver los estudiantes.</p>
                        </div>
                    </div>

                    <a id="btnExportarPDF" href="#" class="btn btn-primary" target="_blank" style="display: none;margin-left: 15px;">
                        <i class="fa fa-file-pdf-o"></i> Exportar a PDF
                    </a>
                
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>

                    </div>
                </div>
            </div>

            </div>
            </div>
        </div>
    </div>
</div>
        <!-- /.row -->

        <hr>

        <!-- Footer -->
</div>
    <!-- /.container -->

    <!-- jQuery -->
    <script src="../js/jquery.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="../js/bootstrap.min.js"></script>

    <script>
    
    function mostrarEstudiantes(grupoId) {
        if (!grupoId) {
            $('#listaEstudiantes').html('<p class="text-muted">Seleccione un grupo para ver los estudiantes.</p>');
            return;
        }

        $.ajax({
            url: 'buscar_estudiantes_por_grupo.php',
            type: 'GET',
            data: { grupo_id: grupoId },
            success: function(respuesta) {
                $('#listaEstudiantes').html('<ul class="list-group">' + respuesta + '</ul>');
            },
            error: function() {
                $('#listaEstudiantes').html('<p class="text-danger">Error al cargar estudiantes.</p>');
            }
        });
    }
</script>

<script>
    document.getElementById('grupoSelect').addEventListener('change', function () {
        var grupoId = this.value;
        var exportBtn = document.getElementById('btnExportarPDF');

        if (grupoId) {
            // Ruta absoluta con el grupo dinámico
            exportBtn.href = '/Proyecto SIAD/directivos/reportes/reporte_estudiantes_por_grupo.php?grupo_id=' + grupoId;
            exportBtn.style.display = 'inline-block';
        } else {
            exportBtn.href = '#';
            exportBtn.style.display = 'none';
        }
    });

    // Ocultar al cargar
    document.addEventListener('DOMContentLoaded', function () {
        var grupoId = document.getElementById('grupoSelect').value;
        if (!grupoId) {
            document.getElementById('btnExportarPDF').style.display = 'none';
        }
    });
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const selectGrupo = document.getElementById('grupoSelectAsignaturas');
  const container = document.getElementById('asignaturasContainer');
  const btnPDF = document.getElementById('btnExportarPDF_Asignaturas'); // <-- Referencia al botón

  selectGrupo.addEventListener('change', function() {
    var grupoId = this.value;
    container.innerHTML = '';
    btnPDF.style.display = 'none'; // Ocultamos por defecto

    if (grupoId) {
      fetch('/Proyecto SIAD/directivos/buscar_asignaturas_por_grupo.php?grupo_id=' + grupoId)
        .then(response => response.json())
        .then(data => {
          if (data.length > 0) {
            let html = '<ul>';
            data.forEach(item => {
              html += `<li><strong>${item.asignatura}</strong> - ${item.docente}</li>`;
            });
            html += '</ul>';
            container.innerHTML = html;

            // Mostrar botón PDF
            btnPDF.href = `reportes/reporte_asignaturas_por_grupo.php?grupo_id=${grupoId}`;
            btnPDF.style.display = 'inline-block';
            console.log("Asignaturas encontradas, mostrando botón PDF");
          } else {
            container.innerHTML = 'No hay asignaturas registradas para este grupo.';
          }
        })
        .catch(error => {
          container.innerHTML = 'Error al cargar asignaturas.';
          console.error(error);
        });
    }
  });
});
</script>


    <?php
        include($_SERVER['DOCUMENT_ROOT'] . '/Proyecto SIAD/includes/footer.php');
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
