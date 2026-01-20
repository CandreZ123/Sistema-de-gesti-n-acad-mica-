<?php
session_start();
include 'conexion.php';  // Asegúrate de que el archivo conexion.php está configurado correctamente.

if (isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 1) {
        $user = $_SESSION['NombreUsuario'];
        $codigo = $_SESSION["Codigo"];

        // Consulta para recuperar la foto del usuario
        $consulta = mysqli_query($conexion, "SELECT Foto FROM usuarios WHERE Codigo = '$codigo'");
        if (!$consulta) {
            die("Error en la consulta: " . mysqli_error($conexion));
        }

        $foto = ''; // Default photo value in case there is no photo
        while ($filas = mysqli_fetch_assoc($consulta)) {
            $foto = $filas['Foto']; // Recupera la foto del usuario
        }

        // Consultas para los demás datos
        $consulta1 = "SELECT idDocente, CONCAT(NombresDocente, ' ', ApellidosDocente) AS Docentes FROM docentes";
        $docente = mysqli_query($conexion, $consulta1);

      //  $consulta2 = "SELECT idAsignatura, NombreAsignatura FROM asignaturas";
      //  $asignatura = mysqli_query($conexion, $consulta2);

        $consulta3 = "SELECT idGrupo, NumeroGrupo FROM grupos";
        $grupo = mysqli_query($conexion, $consulta3);

        $consulta4 = "SELECT idTurno, NombreTurno FROM turnos";
        $turno = mysqli_query($conexion, $consulta4);

        $consulta5 = "SELECT idHorario, NombreHorario FROM horarios";
        $horario = mysqli_query($conexion, $consulta5);
    }
} else {
    echo '<script> window.location="../login.php"; </script>';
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
    <title>ITST Reporte Asignaciones</title>
    <link rel="shortcut icon" href="../imagenes/planificacion.png" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.js"></script>
    <script src="js/back-to-top.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="asignaciones/myjava.js"></script>

    <link href="css/sweetalert.css" rel="stylesheet">
    <script src="js/functions.js"></script>
    <script src="js/sweetalert.min.js"></script>

    
     <!-- Bootstrap CSS -->
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

</head>
<body>
    <?php include ('menuAdmin.php'); ?>
    <br><br><br><br>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-md-3">
                    <img src="../imagenes/" width="80" height="80" class="img-responsive">
                </div>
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
                    <li class="active">Asignaciones</li>
                </ol>
            </div>
        </div> 
        <!-- /.row -->
        <div class="row">
            <div class="col-md-9">
                <div class="container">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <center><h4><b>Administracion de Asignaciones</b></h4></center>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-1"><h4>Buscar:</h4></div>
                                <div class="col-md-5">
                                    <input type="text" name="s" id="bs-prod" class="form-control" placeholder="Escribir la Descripcion de la Asignacion">
                                </div>
                                <div class="col-md-6">
                                    <button id="nuevo-producto" class="btn btn-success"> <i class="glyphicon glyphicon-plus"></i> Nueva Asignacion</button> 
                                    <a href="reportes/Reporte_Asignaciones.php" target="_blank">
                                      <button class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Exportar a PDF</button>
                                    </a>
                                </div>
                            </div>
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
                                        include('conexion.php');
                                        $numeroRegistros = mysqli_num_rows(mysqli_query($conexion, "SELECT * FROM asignaciones"));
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
                  <h4 class="modal-title" style="color:white;" id="myModalLabel">
                    <b><i class='glyphicon glyphicon-share-alt'></i>&nbsp;&nbsp;Asignaciones</b></h4>
                      </div>
                        <form id="formulario" class="form-group" onsubmit="return agregarRegistro();">
                          <div class="modal-body">
                            <!-- Campo oculto para el ID del registro -->
                            <input type="text" class="form-control" required readonly id="id-registro" name="id-registro" readonly="readonly" style="visibility:hidden; height:5px;"/>
                            
                            <!-- Campo Proceso (oculto) -->
                            <div class="form-group">
                              <label for="codigo" class="col-md-2 control-label">Proceso:</label>
                              <div class="col-md-10">
                                <input type="text" class="form-control" required readonly id="pro" name="pro" hidden="true" />
                              </div>
                            </div>
                            <br>
                            
                            <!-- Campo Descripción -->
                            <div class="form-group">
                              <label for="nombre" class="col-md-2 control-label">Descripcion:</label>
                              <div class="col-md-10">
                                <input type="text" class="form-control" id="nombre" name="nombre" required maxlength="50">
                              </div>
                            </div>
                            <br>
                            
                            <!-- Campo Docente -->
                            <div class="form-group">
                              <label for="docente" class="col-md-2 control-label">Docente:</label>
                              <div class="col-md-10">
                                <select class="form-control" id="docente" name="docente">
                                  <?php 
                                  while($fila = mysqli_fetch_assoc($docente)){
                                    echo "<option value='".$fila['idDocente']."'>".$fila['Docentes']."</option>";
                                  }
                                  ?>
                                </select>
                              </div>
                            </div>
                            <br>
                            
                            <!-- Campo Asignatura -->
                            <div class="form-group">
                                <label for="asignatura" class="col-md-2 control-label">Asignatura:</label>
                                <div class="col-md-10">
                                    <select class="form-control" id="asignatura" name="asignatura" required disabled>
                                        <option value="">-- Seleccione un grupo primero --</option>
                                    </select>
                                </div>
                            </div>
                          
                            <br>
                            
                            <!-- Campo Grupo -->
                            <div class="form-group">
                              <label for="grupo" class="col-md-2 control-label">Grupo:</label>
                              <div class="col-md-10">
                                <select class="form-control" id="grupo" name="grupo" required>
                                  <?php 
                                  while($fila = mysqli_fetch_assoc($grupo)){
                                    echo "<option value='".$fila['idGrupo']."'>".$fila['NumeroGrupo']."</option>";
                                  }
                                  ?>
                                </select>
                              </div>
                            </div>
                            <br>
                            <!-- Campo Día -->
<div class="form-group">
  <label for="dia" class="col-md-2 control-label">Día:</label>
  <div class="col-md-10">
    <select class="form-control" id="dia" name="dia" required>
      <option value="Lunes">Lunes</option>
      <option value="Martes">Martes</option>
      <option value="Miércoles">Miércoles</option>
      <option value="Jueves">Jueves</option>
      <option value="Viernes">Viernes</option>
    </select>
  </div>
</div>

                            
                            
                            <br>
                            
                            <!-- Campo Turno -->
                            <div class="form-group">
                              <label for="turno" class="col-md-2 control-label">Turno:</label>
                              <div class="col-md-10">
                                <select class="form-control" id="turno" name="turno" required>
                                  <?php 
                                  while($fila = mysqli_fetch_assoc($turno)){
                                    echo "<option value='".$fila['idTurno']."'>".$fila['NombreTurno']."</option>";
                                  }
                                  ?>
                                </select>
                              </div>
                            </div>
                            <br>
                            
                            <!-- Campo Horario -->
                            <div class="form-group">
                              <label for="horario" class="col-md-2 control-label">Horario:</label>
                              <div class="col-md-10">
                                <select class="form-control" id="horario" name="horario" required>
                                  <?php 
                                  while($fila = mysqli_fetch_assoc($horario)){
                                    echo "<option value='".$fila['idHorario']."'>".$fila['NombreHorario']."</option>";
                                  }
                                  ?>
                                </select>
                              </div>
                            </div>
                            <br>
                            
                            <!-- Campo Estado -->
                            <div class="form-group">
                              <label for="estado" class="col-md-2 control-label">Estado:</label>
                              <div class="col-md-10">
                                <select class="form-control" id="estado" name="estado" required>
                                  <option value="1" selected>Activo</option>
                                  <option value="0">Inactivo</option>
                                </select>
                              </div>
                            </div>
                            <br>
                            
                            <!-- Campo Numero -->
                            <div class="form-group">
                              <label for="numero" class="col-md-2 control-label">Numero:</label>
                              <div class="col-md-10">
                                <input type="number" class="form-control" id="numero" name="numero" required>
                              </div>
                            </div>
                            <br>
                            
                            <div id="mensaje"></div>           
                          </div>         
                          <div class="modal-footer">
                          <input type="submit" value="Registrar" class="btn btn-success" id="reg"/>
                          <input type="submit" value="Editar" class="btn btn-warning" id="edi"/>
                          </div>
                        </form>
                      </div><!-- /.modal-content -->
                    </div><!-- /.modal-dialog -->
                  </div><!-- /.modal -->
                      </form>
                      </div>
                    </div>
                  </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <hr>
    </div>

    <!-- jQuery primero, después Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    // Cuando cambia la selección de grupo
    $('#grupo').change(function() {
        var idGrupo = $(this).val();
        
        if(idGrupo) {
            // Habilitar el select de asignaturas
            $('#asignatura').prop('disabled', false);
            
            // Cargar asignaturas para este grupo
            $.ajax({
                url: 'obtener_asignaturas_grupo.php',
                type: 'POST',
                data: {idGrupo: idGrupo},
                dataType: 'json',
                success: function(data) {
                    var options = '<option value="">-- Seleccione una asignatura --</option>';
                    $.each(data, function(index, asignatura) {
                        options += '<option value="'+asignatura.idAsignatura+'">'+asignatura.NombreAsignatura+'</option>';
                    });
                    $('#asignatura').html(options);
                },
                error: function() {
                    $('#asignatura').html('<option value="">Error al cargar asignaturas</option>');
                }
            });
        } else {
            $('#asignatura').html('<option value="">-- Seleccione un grupo primero --</option>').prop('disabled', true);
        }
    });
});
</script>
   
</body>
</html>

