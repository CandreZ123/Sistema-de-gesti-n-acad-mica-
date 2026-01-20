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
          $consulta_grupos = "SELECT DISTINCT g.idGrupo, g.NombreGrupo 
                             FROM asignaciones a
                             INNER JOIN grupos g ON a.idGrupo = g.idGrupo
                             WHERE a.idDocente = $codigo AND a.Estado = 1
                             ORDER BY g.NombreGrupo";
          $grupos = mysqli_query($conexion, $consulta_grupos);
          
          // Consulta para obtener la foto del docente
          $consultaD = mysqli_query($conexion,"SELECT Foto FROM docentes WHERE idDocente = $codigo");                  
          while($filas = mysqli_fetch_array($consultaD)){
              $foto = $filas['Foto'];                           
          }

          // Consulta para obtener el nombre del docente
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
    <title>ITST Informe Evaluativo</title>
     <link rel="shortcut icon" href="../imagenes/favicon.ico" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.js"></script>
    <script src="js/back-to-top.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="informe_estudiantes/myjava.js"></script>
    <style>
        .panel-grupo {
            margin-bottom: 20px;
        }
        .panel-grupo .panel-heading {
            font-weight: bold;
        }
        .asignatura-item {
            margin-bottom: 15px;
            border-left: 3px solid #337ab7;
            padding-left: 10px;
        }
        .estudiantes-list {
            margin-top: 10px;
            padding-left: 20px;
        }
    </style>
</head>
<body>
    <?php include ('menu_inicio_docente.php'); ?>
    <br><br><br><br>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-md-3">
                    <img src="../" width="80" height="80" class="img-responsive">
                </div>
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
                    <li class="active">Informe Evaluativo</li>
                </ol>
            </div>
        </div> 
        <div class="row">
            <?php include('../docentes/menu_docente.php'); ?>
            <div class="col-md-9">
                <div class="panel panel-primary">
                    <div class="panel-heading text-center">
                        <h4><b>Informe Evaluativo</b></h4>
                    </div>
                    <div class="panel-body">
                        <!-- Sección de grupos, asignaturas y estudiantes -->
                        <div class="row">
                            <div class="col-md-12">
                                <h3>Mis Grupos y Asignaturas</h3>
                                <?php
                                if(mysqli_num_rows($grupos) > 0) {
                                    while($grupo = mysqli_fetch_assoc($grupos)) {
                                        echo '<div class="panel panel-default panel-grupo">';
                                        echo '<div class="panel-heading">Grupo: ' . $grupo['NombreGrupo'] . '</div>';
                                        echo '<div class="panel-body">';
                                        
                                        // Consulta para obtener las asignaturas del docente en este grupo
                                        $consulta_asignaturas = "SELECT a.idAsignatura, a.NombreAsignatura 
                                                                 FROM asignaciones asg
                                                                 INNER JOIN asignaturas a ON asg.idAsignatura = a.idAsignatura
                                                                 WHERE asg.idDocente = $codigo 
                                                                 AND asg.idGrupo = " . $grupo['idGrupo'] . "
                                                                 AND asg.Estado = 1
                                                                 ORDER BY a.NombreAsignatura";
                                        $asignaturas = mysqli_query($conexion, $consulta_asignaturas);
                                        
                                        if(mysqli_num_rows($asignaturas) > 0) {
                                            while($asignatura = mysqli_fetch_assoc($asignaturas)) {
                                                echo '<div class="asignatura-item">';
                                                echo '<h4>' . $asignatura['NombreAsignatura'] . '</h4>';
                                                
                                                // Consulta para obtener los estudiantes de este grupo y asignatura
                                                $consulta_estudiantes = "SELECT e.idEstudiante, 
                                                                        CONCAT(e.NombresEstudiante, ' ', e.ApellidosEstudiante) AS Estudiante
                                                                        FROM inscripciones_Asignaturas ia
                                                                        INNER JOIN estudiantes e ON ia.idEstudiante = e.idEstudiante
                                                                        WHERE ia.idAsignatura = " . $asignatura['idAsignatura'] . "
                                                                        AND ia.idGrupo = " . $grupo['idGrupo'] . "
                                                                        ORDER BY Estudiante";
                                                $estudiantes = mysqli_query($conexion, $consulta_estudiantes);
                                                
                                                if(mysqli_num_rows($estudiantes) > 0) {
                                                    echo '<div class="estudiantes-list">';
                                                    echo '<h5>Estudiantes:</h5>';
                                                    echo '<ul>';
                                                    while($estudiante = mysqli_fetch_assoc($estudiantes)) {
                                                        echo '<li>' . $estudiante['Estudiante'] . '</li>';
                                                    }
                                                    echo '</ul>';
                                                    echo '</div>';
                                                } else {
                                                    echo '<p>No hay estudiantes inscritos en esta asignatura.</p>';
                                                }
                                                
                                                echo '</div>'; // cierre asignatura-item
                                            }
                                        } else {
                                            echo '<p>No tienes asignaturas asignadas en este grupo.</p>';
                                        }
                                        
                                        echo '</div>'; // cierre panel-body
                                        echo '</div>'; // cierre panel-grupo
                                    }
                                } else {
                                    echo '<div class="alert alert-warning">No tienes grupos asignados.</div>';
                                }
                                ?>
                            </div>
                        </div>

                        <!-- Sección del formulario para evaluaciones -->
                        <div class="row">
                            <div class="col-md-1"><h4>Buscar:</h4></div>
                            <div class="col-md-5">
                                <input type="text" name="s" id="bs-prod" class="form-control" placeholder="Escriba el Numero de Carnet del Estudiante">
                            </div>
                            <div class="col-md-6">
                                <button id="nuevo-producto" class="btn btn-success">
                                    <i class="glyphicon glyphicon-plus"></i> Nuevo Informe
                                </button> 
                                <a href="/proyecto SIAD/docentes/reportes/Reporte_InformeEvaluativo.php" target="_blank">
                                    <button class="btn btn-primary">
                                        <i class="fa fa-file-pdf-o"></i> Exportar PDF
                                    </button>
                                </a>
                            </div>
                            <br><br>
                            <div class="registros" style="width:100%;" id="agrega-registros"></div>
                            <div class="col-md-6 text-left">
                                <center>
                                    <ul class="pagination" id="pagination"></ul>
                                </center>
                            </div>
                            <div class="col-md-6">
                                <center>
                                <h4 style="font-weight: bold;">
                                    <?php
                                    $numeroRegistros = mysqli_num_rows(mysqli_query($conexion,"SELECT * FROM informe_evaluativo WHERE idDocente = $codigo"));
                                    echo "Registros Totales: $numeroRegistros";
                                    ?>
                                </h4>
                                </center>
                            </div>
                        </div>

                        <!-- MODAL PARA EL REGISTRO -->
                        <div class="modal fade" id="registra-datos" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                              <div class="modal-content">
                                <div class="modal-header" style="background:#337ab7; text-align: center;">
                                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                  <h4 class="modal-title" style="color:white;" id="myModalLabel">
                                    <b><i class='glyphicon glyphicon-pencil'></i>&nbsp;&nbsp;Nuevo Informe Evaluativo</b>
                                  </h4>
                                </div>
                                <form id="formulario" class="form-group" onsubmit="return agregarRegistro();">
                                    <div class="modal-body">
                                        <!-- ID oculto para editar -->
                                        <input type="hidden" id="id-registro" name="id-registro" />

                                        <!-- Proceso: nuevo o editar -->
                                        <input type="hidden" id="pro" name="pro" required />

                                        <div class="form-group">
                                            <label for="grupo" class="control-label">Grupo:</label>
                                            <select class="form-control" id="grupo" name="grupo" required onchange="cargarAsignaturas(this.value);">
                                                <option value="">--Seleccione un grupo--</option>
                                                <?php 
                                                // Volvemos a ejecutar la consulta de grupos para el select
                                                $grupos_select = mysqli_query($conexion, $consulta_grupos);
                                                while($grupo = mysqli_fetch_assoc($grupos_select)) {
                                                    echo "<option value='".$grupo['idGrupo']."'>".$grupo['NombreGrupo']."</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="asignatura" class="control-label">Asignatura:</label>
                                            <select class="form-control" id="asignatura" name="asignatura" required onchange="cargarEstudiantes(this.value, document.getElementById('grupo').value);">
                                                <option value="">--Seleccione una asignatura--</option>
                                                <!-- Las opciones se cargarán dinámicamente con JavaScript -->
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="estudiante" class="control-label">Estudiante:</label>
                                            <select class="form-control" id="estudiante" name="estudiante" required>
                                                <option value="">--Seleccione un estudiante--</option>
                                                <!-- Las opciones se cargarán dinámicamente con JavaScript -->
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="observaciones" class="control-label">Observaciones:</label>
                                            <textarea class="form-control" id="observaciones" name="observaciones" required maxlength="500"></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="periodo" class="control-label">Periodo:</label>
                                            <input type="text" class="form-control" id="periodo" name="periodo" required maxlength="50" placeholder="Ejemplo: 2024-1" />
                                        </div>

                                        <div class="form-group">
                                            <label for="puntaje" class="control-label">Puntaje:</label>
                                            <input type="number" step="0.01" class="form-control" id="puntaje" name="puntaje" required min="0" max="100" />
                                        </div>

                                        <div class="form-group">
                                            <label for="fecha_inicio" class="control-label">Fecha Inicio:</label>
                                            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required />
                                        </div>

                                        <div class="form-group">
                                            <label for="fecha_fin" class="control-label">Fecha Fin:</label>
                                            <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required />
                                        </div>

                                        <div id="mensaje"></div>           
                                    </div>         
                                    <div class="modal-footer">
                                        <input type="submit" value="Registrar" class="btn btn-success" id="reg"/>
                                        <input type="submit" value="Editar" class="btn btn-warning" id="edi"/>
                                    </div>
                                </form>
                              </div>
                            </div>
                        </div>
                    </div> <!-- panel-body -->
                </div> <!-- panel -->
            </div> <!-- col-md-9 -->
        </div> <!-- row -->
        <hr>
    </div> <!-- container -->
    <?php include('../includes/footer.php'); ?>

    <script>
    // Función para cargar asignaturas según el grupo seleccionado
    function cargarAsignaturas(idGrupo) {
        if(idGrupo != '') {
            $.ajax({
                url: 'cargar_asignaturas.php',
                method: 'POST',
                data: {idGrupo: idGrupo, idDocente: <?php echo $codigo; ?>},
                success: function(data) {
                    $('#asignatura').html(data);
                    $('#estudiante').html('<option value="">--Seleccione un estudiante--</option>');
                }
            });
        } else {
            $('#asignatura').html('<option value="">--Seleccione una asignatura--</option>');
            $('#estudiante').html('<option value="">--Seleccione un estudiante--</option>');
        }
    }

    // Función para cargar estudiantes según asignatura y grupo
    function cargarEstudiantes(idAsignatura, idGrupo) {
        if(idAsignatura != '' && idGrupo != '') {
            $.ajax({
                url: 'cargar_estudiantes.php',
                method: 'POST',
                data: {idAsignatura: idAsignatura, idGrupo: idGrupo},
                success: function(data) {
                    $('#estudiante').html(data);
                }
            });
        } else {
            $('#estudiante').html('<option value="">--Seleccione un estudiante--</option>');
        }
    }
    </script>
</body>
</html>

<?php
     } else {
        echo '<script>window.location="../index.php";</script>';
     }
} else {
     echo '<script>window.location="../index.php";</script>';
}
?>