<?php
session_start();
include '../admin/conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
     if ($_SESSION["NivelUsuario"] == 2) {
            $user = $_SESSION['NombreUsuario'];
            $codigo = $_SESSION["Codigo"];
        ?>
           <?php 
          // Consulta para obtener los grupos del docente
          $consultaGrupos = "SELECT DISTINCT g.idGrupo, g.NombreGrupo 
                            FROM asignaciones a 
                            INNER JOIN grupos g ON a.idGrupo = g.idGrupo
                            WHERE a.idDocente = $codigo AND a.Estado = 1";
          $grupos = mysqli_query($conexion, $consultaGrupos);
          
          // Consulta para obtener datos del docente
          $consultaD = mysqli_query($conexion,"SELECT Foto FROM docentes WHERE idDocente = $codigo");                  
          while($filas = mysqli_fetch_array($consultaD)){
              $foto = $filas['Foto'];                           
          }

          $consultaD2 = mysqli_query($conexion,"SELECT CONCAT(NombresDocente, ' ', ApellidosDocente) AS Docente FROM docentes WHERE idDocente = $codigo"); 
          while($filas2 = mysqli_fetch_array($consultaD2)){
              $docente = $filas2['Docente'];                           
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
    <title>ITST Evaluacion Estudiantes</title>
     <link rel="shortcut icon" href="../imagenes/favicon.ico" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.js"></script>
    <script src="js/back-to-top.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="evaluacion_estudiantes/myjava.js"></script>
    <script>
    $(document).ready(function(){
        // Cuando se selecciona un grupo
        $('#grupo').change(function(){
            var grupoId = $(this).val();
            var docenteId = <?php echo $codigo; ?>;
            
            if(grupoId) {
                // Obtener asignaturas para ese grupo
                $.ajax({
                    type: 'POST',
                    url: 'evaluacion_estudiantes/get_asignaturas.php',
                    data: {grupo_id: grupoId, docente_id: docenteId},
                    success: function(asignaturas){
                        $('#asignatura').html(asignaturas);
                        
                        // Obtener estudiantes para ese grupo
                        $.ajax({
                            type: 'POST',
                            url: 'evaluacion_estudiantes/get_estudiantes.php',
                            data: {grupo_id: grupoId},
                            success: function(estudiantes){
                                $('#estudiante').html(estudiantes);
                            }
                        });
                    }
                });
            }
        });
    });
    </script>
</head>
<body>
           <?php
        include ('menu_inicio_docente.php');
            ?>
       <br><br><br><br>
        <div class="container">
            <div class="row">
            <div class="col-lg-12">
            <div class="col-md-3"><img src="../" width="80" height="80" class="img-responsive"></div>
             <div class="col-md-6">         
               
                <img src="../imagenes/Docen.png" class="img-responsive">
                     
             </div>
               <div class="col-md-3">
                    <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                    <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
                </div> 

            </div>
             <div class="col-lg-12">
                    <ol class="breadcrumb">
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="docentes.php">Docentes</a></li>
                    <li class="active">Evaluacion de Estudiantes</li>
                </ol>
            </div>
        </div> 
        <!-- /.row -->
        <!-- Content Row -->
        <div class="row">
            <!-- Content Column -->
            <?php include('../docentes/menu_docente.php'); ?>
            <div class="col-md-9">
                <div class="containe">
      <div class="panel panel-primary">
        <div class="panel-heading">
            <div class="btn-group pull-right">
            </div>
            <center><h4><b>Evaluacion de Estudiantes</b></h4></center>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-1"><h4>Buscar:</h4></div>
               
                <div class="col-md-5">
                    <input type="text" name="s" id="bs-prod" class="form-control" placeholder="Escriba el Numero de Carnet del Estudiante">
                </div>
                <div class="col-md-6">
                    <button id="nuevo-producto" class="btn btn-success"> <i class="glyphicon glyphicon-plus"></i> Nueva Evaluacion</button> 
                    <a href="reportes/Reporte_Evaluaciones.php" target="_blank">
                        <button class="btn btn-primary">
                            <i class="fa fa-file-pdf-o"></i> Exportar PDF
                        </button>
                    </a>
                </div>
            </div>
            <!-- Añade esto en la sección del panel-body, después del buscador y antes de la tabla de registros -->
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4><i class="fa fa-thumb-tack"></i> Resumen de Evaluaciones</h4>
            </div>
            <div class="panel-body">
                <?php
                // Consulta para obtener el resumen de evaluaciones por grupo
                $resumenQuery = "SELECT g.NombreGrupo, a.NombreAsignatura, 
                                COUNT(e.id) as total_evaluaciones,
                                MAX(e.FechaEvaluacion) as ultima_fecha
                         FROM evaluaciones e
                         INNER JOIN estudiantes est ON e.estudiante_id = est.idEstudiante
                         INNER JOIN grupos g ON est.IdGrupo = g.idGrupo
                         INNER JOIN asignaturas a ON e.asignatura_id = a.idAsignatura
                         WHERE e.idDocente = $codigo
                         GROUP BY g.NombreGrupo, a.NombreAsignatura
                         ORDER BY ultima_fecha DESC";
                
                $resumenResult = mysqli_query($conexion, $resumenQuery);
                
                if(mysqli_num_rows($resumenResult) > 0) {
                    echo '<div class="list-group">';
                    while($resumen = mysqli_fetch_assoc($resumenResult)) {
                        $fechaFormateada = date('d/m/Y', strtotime($resumen['ultima_fecha']));
                        echo '<div class="list-group-item">
                                <h5 class="list-group-item-heading">
                                    <strong>'.$resumen['NombreGrupo'].'</strong> ('.$resumen['NombreAsignatura'].')
                                </h5>
                                <p class="list-group-item-text">
                                    <span class="badge">'.$resumen['total_evaluaciones'].'</span> evaluaciones - 
                                    Última: '.$fechaFormateada.'
                                </p>
                              </div>';
                    }
                    echo '</div>';
                    
                    // Total general de evaluaciones
                    $totalQuery = "SELECT COUNT(*) as total FROM evaluaciones WHERE idDocente = $codigo";
                    $totalResult = mysqli_query($conexion, $totalQuery);
                    $total = mysqli_fetch_assoc($totalResult);
                    
                    echo '<div class="alert alert-info" style="margin-top:15px;">
                            <strong>Total general:</strong> '.$total['total'].' evaluaciones registradas
                          </div>';
                } else {
                    echo '<div class="alert alert-warning">No hay evaluaciones registradas aún.</div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Añade este estilo en el head -->
<style>
    .list-group-item {
        border-left: 4px solid #337ab7;
        margin-bottom: 5px;
    }
    .list-group-item-heading {
        color: #337ab7;
    }
    .badge {
        background-color: #5cb85c;
    }
</style>
            <br><br>
    
            <div class="registros" style="width:100%;" id="agrega-registros"></div>
            <div class="col-md-6" style="text-align: left;">
                <center>
                    <ul class="pagination" id="pagination"></ul>
                </center>
            </div>
            <div class="col-md-6">
                <center>
                    <h4 style="font-weight: bold;"> 
                        <?php
                            $numeroRegistros = mysqli_num_rows(mysqli_query($conexion,"SELECT * FROM evaluaciones WHERE idDocente = $codigo"));
                            echo "Registros Totales: $numeroRegistros";
                        ?>
                    </h4>
                </center>
            </div>
   
  
    <!-- MODAL PARA EL REGISTRO-->
    <div class="modal fade" id="registra-datos" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header" style="background:#337ab7; text-align: center;">
              <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
              <h4 class="modal-title" style="color:white;" id="myModalLabel"><b>
              <i class='glyphicon glyphicon-pencil'></i>&nbsp;&nbsp;Evaluacion a los Estudiantes</b></h4>
            </div>
            <form id="formulario" class="form-group" onsubmit="return agregarRegistro();">
            <div class="modal-body">

            <input type="text" class="form-control" required readonly id="id-registro" name="id-registro" readonly="readonly" style="visibility:hidden; height:5px;"/>

                 <div class="form-group"> <label for="codigo" class="col-md-4 control-label">Proceso:</label>
                    <div class="col-md-8"><input type="text" class="form-control" required readonly id="pro" name="pro" hidden="true" /></div>
                   </div> <br>
                     <div class="form-group"> <label for="carnet" class="col-md-4 control-label">Observaciones:</label>
                     <div class="col-md-8">
                     <textarea class="form-control" id="observaciones" name="observaciones" required maxlength="100"></textarea>
                     </div>
               </div> <br>
               
               <!-- Nuevo campo para seleccionar grupo -->
               <div class="form-group"> 
                   <label for="grupo" class="col-md-4 control-label">Grupo:</label>
                   <div class="col-md-8">
                       <select class="form-control" id="grupo" name="grupo" required>
                           <option value="">Seleccione un grupo</option>
                           <?php 
                               while($grupo = mysqli_fetch_array($grupos)){
                                   echo "<option value='".$grupo['idGrupo']."'>".$grupo['NombreGrupo']."</option>";
                               }
                           ?>
                       </select>
                   </div>
               </div> <br>

               <div class="form-group"> 
                   <label for="asignatura" class="col-md-4 control-label">Asignatura:</label>
                   <div class="col-md-8">
                       <select class="form-control" id="asignatura" name="asignatura" required>
                           <option value="">Seleccione primero un grupo</option>
                       </select>
                   </div>
               </div> <br>

               <div class="form-group"> 
                   <label for="estudiante" class="col-md-4 control-label">Estudiante:</label>
                   <div class="col-md-8">
                       <select class="form-control" id="estudiante" name="estudiante" required>
                           <option value="">Seleccione primero un grupo</option>
                       </select>
                   </div>
               </div> <br>
                    
                    <div class="form-group">
                        <label for="unidad" class="col-md-4 control-label">Unidad:</label>
                        <div class="col-md-8">
                            <select class="form-control" id="unidad" name="unidad">
                                <option>Unidad I</option>
                                <option>Unidad II</option>
                                <option>Unidad III</option>
                                <option>Unidad IV</option>
                                <option>Unidad V</option>
                                <option>Unidad VI</option>
                            </select>
                        </div>
                    </div>

                <div class="form-group"> <label for="carnet" class="col-md-4 control-label">Tarea:</label>
                    <div class="col-md-8"><input type="text" class="form-control" id="tarea" name="tarea" required maxlength="50"></div>
                </div> <br>
                <div class="form-group">
                <label for="carnet" class="col-md-4 control-label">Puntaje:</label>
                <div class="col-md-8">
                    <input type="number" class="form-control" name="puntaje" id="puntaje" required maxlength="50" step="0.01" min="0">
                </div>
                </div>

                <br><br><br>

                <div id="mensaje"></div>           
             </div>         
            <div class="modal-footer">
                <input type="submit" value="Registrar" class="btn btn-success" id="reg"/>
                <input type="submit" value="Editar" class="btn btn-warning"  id="edi"/>
            </div>
            </form>
          </div>
        </div>
      </div>
            </div>
        </div>
    </div>

            </div>
                    
        </div>
        <!-- Fin del Panel -->
      </div>
    </div>
</div>
</div>
        <hr>
    </div>
    <?php
    include('../includes/footer.php');
    ?>
<script>

$(document).ready(function(){
    // Cuando se selecciona un grupo
    $('#grupo').change(function(){
        var grupoId = $(this).val();
        var docenteId = <?php echo $codigo; ?>;
        
        if(grupoId) {
            // Obtener asignaturas para ese grupo
            $.ajax({
                type: 'POST',
                url: '/Proyecto SIAD/docentes/get_asignaturas.php', 
                data: {
                    grupo_id: grupoId, 
                    docente_id: docenteId
                },
                success: function(asignaturas){
                    $('#asignatura').html(asignaturas);
                    
                    // Obtener estudiantes para ese grupo
                    $.ajax({
                        type: 'POST',
                        url: '/Proyecto SIAD/docentes/get_estudiantes.php',
                        data: {grupo_id: grupoId},
                        success: function(estudiantes){
                            $('#estudiante').html(estudiantes);
                        }
                    });
                }
            });
        }
    });
});
</script>
    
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