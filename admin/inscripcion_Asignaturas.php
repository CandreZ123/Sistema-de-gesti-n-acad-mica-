<?php
session_start();
include 'conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 1) {
        $user = $_SESSION['NombreUsuario'];
        $codigo = $_SESSION["Codigo"];

        $consulta = mysqli_query($conexion, "SELECT Foto FROM usuarios WHERE Codigo = $codigo");                  
        while($filas = mysqli_fetch_array($consulta)) {
            $foto = $filas['Foto'];                           
        }
?>
<?php 
        // Consultas para los dropdowns
        $consulta1 = "SELECT idCarrera, NombreCarrera FROM carreras ORDER BY NombreCarrera";
        $carrera = mysqli_query($conexion, $consulta1);
        
        // Nueva consulta para obtener estudiantes (nombre completo + ID)
        $consulta3 = "SELECT idEstudiante, CONCAT(NombresEstudiante, ' ', ApellidosEstudiante) AS NombreCompleto 
                     FROM estudiantes ORDER BY ApellidosEstudiante, NombresEstudiante";
        $estudiantes = mysqli_query($conexion, $consulta3);

        $consulta = mysqli_query($conexion, "SELECT Foto FROM estudiantes WHERE idEstudiante = $codigo");                  
        while($filas = mysqli_fetch_array($consulta)) {
            $foto = $filas['Foto'];                           
        }

        $consulta2 = mysqli_query($conexion, "SELECT CONCAT(NombresEstudiante, ' ', ApellidosEstudiante) AS Estudiante 
                                              FROM estudiantes WHERE idEstudiante = $codigo"); 
        while($filas2 = mysqli_fetch_array($consulta2)) {
            $estudiante = $filas2['Estudiante'];                           
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Cabecera sin cambios -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>ITST Inscripción Asignaturas</title>
    <link rel="shortcut icon" href="../imagenes/planificacion.png" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="js/jquery-1-10.2.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/back-to-top.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="inscripciones_asignaturas/myjava.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <?php include('menuAdmin.php'); ?>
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
                    <li class="active">Inscripción de Asignaturas </li>
                </ol>
            </div>
        </div> 
        
        <div class="row">
            <div class="col-md-9">
                <div class="container">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <div class="btn-group pull-right"></div>
                            <center><h4><b>Inscripciones de Clases</b></h4></center>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <form id="formulario" class="form-group" action="recibir_inscripcion_asignaturas.php" method="post">
                                    <div class="modal-body">
                                    <input type="hidden" id="id-registro" name="id-registro" value="">
                                    <div class="form-group">
                                        <label for="carrera" class="col-md-3 control-label">Grados:</label>
                                        <div class="col-md-9">
                                            <select class="form-control" id="carrera" name="carrera" required>
                                                <option value="">---- Seleccione un Grado -----</option>
                                                <?php 
                                                while($fila = mysqli_fetch_array($carrera)) {
                                                    echo "<option value='".$fila['idCarrera']."'>".$fila['NombreCarrera']."</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <br>

                                    <div class="form-group">
                                        <label for="grupo" class="col-md-3 control-label">Grupo:</label>
                                        <div class="col-md-9">
                                            <select class="form-control" id="grupo" name="grupo" required disabled>
                                                <option value="">---- Seleccione un Grupo -----</option>
                                            </select>
                                        </div>
                                    </div>
                                    <br>

                                   <div class="form-group">
                                        <label for="asignaturas" class="col-md-3 control-label">Asignaturas:</label>
                                        <div class="col-md-9">
                                            <select class="form-control" id="asignatura" name="asignaturas" required disabled>
                                                <option value="">---- Seleccione una Asignatura -----</option>
                                            </select>
                                            <div class="checkbox" style="margin-top: 10px;">
                                                <label>
                                                    <input type="checkbox" id="todas_asignaturas" name="todas_asignaturas"> 
                                                    Inscribir todas las asignaturas del grupo
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="form-group">
                                    <label for="estudiante" class="col-md-3 control-label">Estudiantes:</label>
                                    <div class="col-md-9">
                                        <select class="form-control" id="estudiante" name="estudiante" disabled>
                                            <option value="">---- Seleccione un Estudiante -----</option>
                                        </select>
                                        <div class="checkbox" style="margin-top: 10px;">
                                            <label>
                                                <input type="checkbox" id="todos_estudiantes" name="todos_estudiantes"> 
                                                Inscribir a todos los estudiantes del grupo
                                            </label>
                                        </div>
                                    </div>
                                    </div>
                                    <br>

                                    <div class="form-group">
                                        <label for="observaciones" class="col-md-3 control-label">Observaciones:</label>
                                        <div class="col-md-9">
                                            <input type="text" class="form-control" id="observaciones" name="observaciones" required placeholder="Escriba las observaciones necesarias">
                                        </div>
                                    </div>
                                    <br><br>
                                    
                                    <div style="margin-top: 10px ">
                                       <center>
                                            <!-- Botón para insertar -->
                                            <input type="submit" id="reg" value="Inscribir Asignatura" class="btn btn-success" />

                                            <!-- Botón para actualizar (oculto al inicio) -->
                                            <input type="submit" id="edi" value="Actualizar Inscripción" class="btn btn-primary" style="display:none;" />
                                        </center>
                                    </div>
                                    </div>
                                </form>
                                <br><br>

                                <div class="row">
                                    <div class="col-md-1"><h4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Buscar:</h4></div>
                                    <div class="col-md-5">
                                        <form name="form1" action="" method="post">
                                            <input type="text" name="txtbuscar" id="txtbuscar" class="form-control" placeholder="Escribir el nombre del Estudiante">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="submit" id="nuevo-producto" class="btn btn-success" value="Buscar Inscripcion"> 
                                        </form>
                                    
                                        <a href="Reporte_Inscripciones.php" target="_blank">
                                            <button class="btn btn-primary">
                                                <i class="fa fa-file-pdf-o"></i> Exportar Listado a PDF
                                            </button>
                                        </a>
                                    </div>
                                </div>
                                <br><br><br>

                                <div class="registros" style="width:100%;" id="agrega-registros">
                                    <?php
                                    include('conexion.php');

                                    $registro = mysqli_query($conexion, "SELECT 
                                        inscripciones_asignaturas.idInscripcion as Codigo, 
                                        carreras.NombreCarrera as Carrera, 
                                        grupos.NombreGrupo as Grupo,
                                        asignaturas.NombreAsignatura as Asignatura, 
                                        CONCAT(estudiantes.NombresEstudiante, ' ', estudiantes.ApellidosEstudiante) as Estudiantes,
                                        inscripciones_asignaturas.fechaInscripcion as fecha, 
                                        inscripciones_asignaturas.observaciones as observaciones 
                                        FROM inscripciones_asignaturas 
                                        INNER JOIN carreras ON inscripciones_asignaturas.idCarrera = carreras.idCarrera 
                                        INNER JOIN grupos ON inscripciones_asignaturas.idGrupo = grupos.idGrupo
                                        INNER JOIN asignaturas ON inscripciones_asignaturas.idAsignatura = asignaturas.idasignatura 
                                        INNER JOIN estudiantes ON inscripciones_asignaturas.idEstudiante = estudiantes.idestudiante");

                                    if (isset($_POST['txtbuscar'])) {
                                        $buscar = mysqli_real_escape_string($conexion, $_POST['txtbuscar']);
                                        $registro = mysqli_query($conexion, "SELECT 
                                            inscripciones_asignaturas.idInscripcion as Codigo, 
                                            carreras.NombreCarrera as Carrera, 
                                            grupos.NombreGrupo as Grupo,
                                            asignaturas.NombreAsignatura as Asignatura, 
                                            CONCAT(estudiantes.NombresEstudiante, ' ', estudiantes.ApellidosEstudiante) as Estudiantes,
                                            inscripciones_asignaturas.fechaInscripcion as fecha, 
                                            inscripciones_asignaturas.observaciones as observaciones 
                                            FROM inscripciones_asignaturas 
                                            INNER JOIN carreras ON inscripciones_asignaturas.idCarrera = carreras.idCarrera 
                                            INNER JOIN grupos ON inscripciones_asignaturas.idGrupo = grupos.idGrupo
                                            INNER JOIN asignaturas ON inscripciones_asignaturas.idAsignatura = asignaturas.idasignatura 
                                            INNER JOIN estudiantes ON inscripciones_asignaturas.idEstudiante = estudiantes.idestudiante
                                            WHERE estudiantes.NombresEstudiante LIKE '%$buscar%' 
                                            OR estudiantes.ApellidosEstudiante LIKE '%$buscar%'"); 
                                    }

                                    echo '<div class="table-responsive">
                                    <table class="table table-striped table-condensed table-hover">
                                        <thead>
                                            <tr>
                                                <th>Grado</th>
                                                <th>Grupo</th>
                                                <th>Asignatura</th>
                                                <th>Estudiante</th>
                                                <th>Fecha</th>
                                                <th>Observaciones</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>';
                                
                                if (mysqli_num_rows($registro) > 0) {
                                    while ($registro2 = mysqli_fetch_array($registro)) {
                                        echo '<tr>
                                            <td>' . $registro2['Carrera'] . '</td>
                                            <td>' . $registro2['Grupo'] . '</td>
                                            <td>' . $registro2['Asignatura'] . '</td>
                                            <td>' . $registro2['Estudiantes'] . '</td>
                                            <td>' . $registro2['fecha'] . '</td>
                                            <td>' . $registro2['observaciones'] . '</td>
                                            <td>
                                                <a href="javascript:editarRegistro(\'' . $registro2['Codigo'] . '\');">
                                                    <img src="images/lapiz.png" width="25" height="25" alt="Editar" title="Editar" />
                                                </a>
                                                <a href="javascript:eliminarRegistro(\'' . $registro2['Codigo'] . '\');">
                                                    <img src="images/borrar.png" width="25" height="25" alt="Eliminar" title="Eliminar" />
                                                </a>
                                            </td>
                                        </tr>';
                                    }
                                } else {
                                    echo '<tr>
                                        <td colspan="7">No se encontraron resultados</td>
                                    </tr>';
                                }
                                
                                echo '</tbody>
                                    </table>
                                </div>';
                                
                                    ?>
                                </div>
                                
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
                                            $numeroRegistros = mysqli_num_rows(mysqli_query($conexion, "SELECT * FROM inscripciones_asignaturas"));
                                            echo "Registros Totales: $numeroRegistros";
                                            ?>
                                        </h4>
                                    </center>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
    </div>
    
    <?php include('../includes/footer.php'); ?>
    <script src="admin/inscripciones_asignaturas/myjava.js"></script>

    <script>
    $(document).ready(function() {
// Cuando cambia el checkbox de todas las asignaturas
    $('#todas_asignaturas').change(function() {
        if($(this).is(':checked')) {
            $('#asignatura').prop('disabled', true).val('');
        } else {
            $('#asignatura').prop('disabled', false);
        }
    });
    
    // Cuando cambia el checkbox de todos los estudiantes
    $('#todos_estudiantes').change(function() {
        if($(this).is(':checked')) {
            $('#estudiante').prop('disabled', true).val('');
        } else {
            $('#estudiante').prop('disabled', false);
        }
    });

    // Cuando cambia la selección de carrera (grado)
    $('#carrera').change(function() {
        var idCarrera = $(this).val();
        
        // Resetear los selects dependientes
        $('#grupo').html('<option value="">---- Seleccione un Grupo -----</option>').prop('disabled', !idCarrera);
        $('#asignatura').html('<option value="">---- Seleccione una Asignatura -----</option>').prop('disabled', true);
        $('#estudiante').html('<option value="">---- Seleccione un Estudiante -----</option>').prop('disabled', true);
        
        if(idCarrera) {
            // Cargar grupos para esta carrera
            $.ajax({
                url: 'obtener_grupos.php',
                type: 'POST',
                data: {idCarrera: idCarrera},
                dataType: 'json',
                success: function(data) {
                    if(data.length > 0) {
                        var options = '<option value="">---- Seleccione un Grupo -----</option>';
                        $.each(data, function(index, grupo) {
                            options += '<option value="'+grupo.idGrupo+'">'+grupo.NombreGrupo+'</option>';
                        });
                        $('#grupo').html(options).prop('disabled', false);
                    } else {
                        $('#grupo').html('<option value="">No hay grupos para este grado</option>');
                    }
                },
                error: function() {
                    $('#grupo').html('<option value="">Error al cargar grupos</option>');
                }
            });
        }
    });

    // Cuando cambia la selección de grupo
    $('#grupo').change(function() {
        var idGrupo = $(this).val();
        
        // Resetear selects dependientes
        $('#asignatura').html('<option value="">---- Seleccione una Asignatura -----</option>').prop('disabled', !idGrupo);
        $('#estudiante').html('<option value="">---- Seleccione un Estudiante -----</option>').prop('disabled', !idGrupo);
        
        if(idGrupo) {
            // Cargar asignaturas para este grupo
            $.ajax({
                url: 'obtener_asignaturas.php',
                type: 'POST',
                data: {idGrupo: idGrupo},
                dataType: 'json',
                success: function(data) {
                    if(data.length > 0) {
                        var options = '<option value="">---- Seleccione una Asignatura -----</option>';
                        $.each(data, function(index, asignatura) {
                            options += '<option value="'+asignatura.idAsignatura+'">'+asignatura.NombreAsignatura+'</option>';
                        });
                        $('#asignatura').html(options).prop('disabled', false);
                    } else {
                        $('#asignatura').html('<option value="">No hay asignaturas para este grupo</option>');
                    }
                }
            });
            
            // Cargar estudiantes para este grupo
            $.ajax({
                url: 'obtener_estudiantes_grupo.php',
                type: 'POST',
                data: {idGrupo: idGrupo},
                dataType: 'json',
                success: function(data) {
                    if(data.length > 0) {
                        var options = '<option value="">---- Seleccione un Estudiante -----</option>';
                        $.each(data, function(index, estudiante) {
                            options += '<option value="'+estudiante.idEstudiante+'">'+estudiante.NombreCompleto+'</option>';
                        });
                        $('#estudiante').html(options).prop('disabled', false);
                    } else {
                        $('#estudiante').html('<option value="">No hay estudiantes en este grupo</option>');
                    }
                }
            });
        }
    });
});
    </script>

</body>
</html>
<?php
    } else {
        echo '<script> alert("No Tienes los permisos para acceder a esta pagina.");</script>';
        echo '<script> window.location="../login.php"; </script>';
    }
} else {
    echo '<script> window.location="../login.php"; </script>';
}
?>