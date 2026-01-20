<?php
session_start();
include '../admin/conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 2) {
        $user = $_SESSION['NombreUsuario'];
        $codigo = $_SESSION["Codigo"];
        
        // Consulta para asignaturas con grupos
        $consulta2 = "SELECT 
                        asignaturas.idAsignatura as ID, 
                        asignaturas.NombreAsignatura as Asignatura,
                        grupos.NumeroGrupo as Grupo,
                        asignaciones.NumeroAsignacion as NumeroAsignado
                      FROM asignaciones 
                      INNER JOIN asignaturas ON asignaciones.idAsignatura = asignaturas.idAsignatura
                      INNER JOIN grupos ON asignaciones.idGrupo = grupos.idGrupo
                      WHERE asignaciones.idDocente = $codigo AND asignaciones.Estado = 1
                      ORDER BY asignaturas.NombreAsignatura, grupos.NumeroGrupo"; 
        $asignatura = mysqli_query($conexion, $consulta2);
        if(!$asignatura) {
            die("Error en consulta2: " . mysqli_error($conexion));
        }
        
        // Consulta para foto del docente
        $consultaD = mysqli_query($conexion, "SELECT Foto FROM docentes WHERE idDocente = $codigo");
        if(!$consultaD) {
            die("Error en consultaD: " . mysqli_error($conexion));
        }
        $foto = mysqli_fetch_assoc($consultaD)['Foto'];
        
        // Consulta para nombre del docente
        $consultaD2 = mysqli_query($conexion, "SELECT CONCAT(NombresDocente, ' ', ApellidosDocente) as Docente FROM docentes WHERE idDocente = $codigo");
        if(!$consultaD2) {
            die("Error en consultaD2: " . mysqli_error($conexion));
        }
        $docente = mysqli_fetch_assoc($consultaD2)['Docente'];
        
        // Consulta MODIFICADA para mostrar todas las tareas con sus grupos y asignaturas
        $consultaTareas = "SELECT 
                            g.NombreGrupo AS grupo,
                            a.NombreAsignatura AS asignatura,
                            pt.tarea,
                            pt.descripcionTarea,
                            pt.FechaPublicacion,
                            pt.FechaPresentacion,
                            pt.CodigoTarea,
                            pt.Unidad,
                            pt.descripcionUnidad
                          FROM planificacion_tareas pt
                          JOIN asignaturas a ON pt.idAsignatura = a.idAsignatura
                          JOIN asignaciones asi ON a.idAsignatura = asi.idAsignatura
                          JOIN grupos g ON asi.idGrupo = g.idGrupo
                          WHERE pt.idDocente = $codigo
                          ORDER BY g.NombreGrupo, a.NombreAsignatura, pt.FechaPublicacion DESC";
        
        $resultTareas = mysqli_query($conexion, $consultaTareas);
        if(!$resultTareas) {
            die("Error en consultaTareas: " . mysqli_error($conexion));
        }
        
        // Contar TOTAL de tareas
        $totalTareas = mysqli_num_rows($resultTareas);
        
        // Contar tareas por grupo
        $consultaTareasPorGrupo = "SELECT 
                                    g.NombreGrupo AS grupo,
                                    COUNT(pt.idPlanificacion) AS total_tareas
                                  FROM planificacion_tareas pt
                                  JOIN asignaciones asi ON pt.idAsignatura = asi.idAsignatura
                                  JOIN grupos g ON asi.idGrupo = g.idGrupo
                                  WHERE pt.idDocente = $codigo
                                  GROUP BY g.NombreGrupo";
        $resultTareasPorGrupo = mysqli_query($conexion, $consultaTareasPorGrupo);
    } else {
        echo '<script>alert("No tienes permisos para acceder a esta página."); window.location="../../login.php";</script>';
        exit();
    }
} else {
    echo '<script>window.location="../../login.php";</script>';
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ITST Planificar Tarea</title>
    <link rel="shortcut icon" href="../imagenes/favicon.ico" type="image/x-icon">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <script src="../js/jquery.js"></script>
    <script src="js/back-to-top.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="planificacion_tareas/myjava.js"></script>
</head>
<body>
    <?php include('menu_inicio_docente.php'); ?>
    <br><br><br><br>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-md-3"><img src="../imagenes/" width="80" height="80" class="img-responsive"></div>
                <div class="col-md-6">         
                    <img src="../imagenes/Docen.png" class="img-responsive">
                </div>
                <div class="col-md-3">
                    <img class="img-circle" src="<?= htmlspecialchars($foto) ?>" width="50" height="50">
                    <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?= htmlspecialchars($user) ?></h5>
                </div> 
            </div>
            <div class="col-lg-12">
                <ol class="breadcrumb">
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="docentes.php">Docentes</a></li>
                    <li class="active">Planificacion de Tareas</li>
                </ol>
            </div>
        </div> 

        <div class="row">
            <?php include('../docentes/menu_docente.php'); ?>
            <div class="col-md-9">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <center><h4><b>Administracion de Planificaciones de Tareas</b></h4></center>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-1"><h4>Buscar:</h4></div>
                            <div class="col-md-5">
                                <input type="text" name="s" id="bs-prod" class="form-control" placeholder="Escriba el Codigo de la Tarea">
                            </div>
                            <div class="col-md-6">
                                <button id="nuevo-producto" class="btn btn-success"> <i class="glyphicon glyphicon-plus"></i> Nueva Planificacion</button> 
                            </div>
                            <br><br>
                            
                            <!-- Sección de Tareas Enviadas por Docente - VERSIÓN MEJORADA -->
                            <div class="col-md-12">
                                <div class="panel panel-info" style="margin-top: 15px; margin-bottom: 15px;">
                                    <div class="panel-heading">
                                        <h4><b>📚 Tareas Enviadas por Docente</b></h4>
                                    </div>
                                    <div class="panel-body">
                                        <?php if(mysqli_num_rows($resultTareas) > 0): ?>
                                            <!-- Resumen de tareas por grupo -->
                                            <div class="alert alert-info">
                                                <h4>📊 Resumen de Tareas</h4>
                                                <ul>
                                                    <?php 
                                                    $totalTareasGrupos = 0;
                                                    while($rowResumen = mysqli_fetch_assoc($resultTareasPorGrupo)): 
                                                        $totalTareasGrupos += $rowResumen['total_tareas'];
                                                    ?>
                                                        <li><strong>Grupo <?= htmlspecialchars($rowResumen['grupo']) ?>:</strong> <?= $rowResumen['total_tareas'] ?> tarea(s)</li>
                                                    <?php endwhile; ?>
                                                    <li><strong>Total de tareas:</strong> <?= $totalTareas ?></li>
                                                </ul>
                                            </div>
                                            
                                            <!-- Listado detallado de tareas -->
                                            <?php 
                                            $resultTareas->data_seek(0); // Reiniciar el puntero del resultado
                                            $grupoActual = '';
                                            while($rowTarea = mysqli_fetch_assoc($resultTareas)): 
                                                if($grupoActual != $rowTarea['grupo']):
                                                    $grupoActual = $rowTarea['grupo'];
                                            ?>
                                                <h4 style="margin-top: 20px; border-bottom: 1px solid #ddd; padding-bottom: 5px;">
                                                    <i class="fa fa-users"></i> Grupo <?= htmlspecialchars($grupoActual) ?>
                                                </h4>
                                            <?php endif; ?>
                                            
                                            <div class="panel panel-default" style="margin-bottom: 15px;">
                                                <div class="panel-heading">
                                                    <h4 class="panel-title">
                                                        <strong><?= htmlspecialchars($rowTarea['asignatura']) ?></strong> - 
                                                        <?= htmlspecialchars($rowTarea['tarea']) ?>
                                                        <span class="pull-right label label-primary">
                                                            <?= htmlspecialchars($rowTarea['Unidad']) ?>
                                                        </span>
                                                    </h4>
                                                </div>
                                                <div class="panel-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <p><strong>Descripción:</strong> <?= htmlspecialchars($rowTarea['descripcionTarea']) ?></p>
                                                            <p><strong>Unidad:</strong> <?= htmlspecialchars($rowTarea['descripcionUnidad']) ?></p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><strong>Código:</strong> <?= htmlspecialchars($rowTarea['CodigoTarea']) ?></p>
                                                            <p><strong>Publicación:</strong> <?= date('d/m/Y H:i', strtotime($rowTarea['FechaPublicacion'])) ?></p>
                                                            <p><strong>Entrega:</strong> <?= date('d/m/Y H:i', strtotime($rowTarea['FechaPresentacion'])) ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <div class="alert alert-warning">
                                                No has enviado tareas a ningún grupo aún.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="registros" style="width:100%;" id="agrega-registros"></div>
                            <div class="col-md-6" style="text-align: left;">
                                <center>
                                    <ul class="pagination" id="pagination"></ul>
                                </center>
                            </div>
                            <div class="col-md-6">
                                <center>
                                    <h4 style="font-weight: bold;"> 
                                        <?= "Total Tareas: $totalTareas" ?>
                                    </h4>
                                </center>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL PARA EL REGISTRO-->
        <div class="modal fade" id="registra-datos" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header" style="background:#d9534f; text-align: center;">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" style="color:white;" id="myModalLabel"><b>
                        <i class='glyphicon glyphicon-align-justify'></i>&nbsp;&nbsp;Planificación de Tareas</b></h4>
                    </div>
                    <form id="formulario" class="form-group" method="POST" action="planificacion_tareas/agrega_planificacion.php" enctype="multipart/form-data">
                        <div class="modal-body">
                            <input type="text" class="form-control" required readonly id="id-registro" name="id-registro" style="visibility:hidden; height:5px;"/>

                            <div class="form-group">
                                <label for="codigo" class="col-md-4 control-label">Proceso:</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" required readonly id="pro" name="pro" hidden="true" />
                                </div>
                            </div> <br>

                            <div class="form-group">
                                <label for="carrera" class="col-md-4 control-label">Número Asignación:</label>
                                <div class="col-md-8">
                                    <select class="form-control" id="numero" name="numero" required>
                                        <?php 
                                        $consultaNumeros = mysqli_query($conexion, 
                                            "SELECT idNumeroAsignacion, numeroAsignado 
                                             FROM numeros_asignaciones 
                                             WHERE IdDocente = $codigo
                                             ORDER BY numeroAsignado");
                                        
                                        if(mysqli_num_rows($consultaNumeros) > 0) {
                                            while($filaNum = mysqli_fetch_array($consultaNumeros)){
                                                echo "<option value='".$filaNum['idNumeroAsignacion']."'>".
                                                     $filaNum['numeroAsignado']."</option>";
                                            }
                                        } else {
                                            echo "<option value=''>No tienes números de asignación</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div> <br>

                            <div class="form-group">
                                <label for="cuatrimestre" class="col-md-4 control-label">Asignatura:</label>
                                <div class="col-md-8">
                                    <select class="form-control" id="asignatura" name="asignatura" required>
                                        <?php 
                                        $asignatura->data_seek(0);
                                        while($fila = mysqli_fetch_array($asignatura)){
                                            echo "<option value='".$fila['ID']."' data-grupo='".$fila['Grupo']."'>".
                                                 htmlspecialchars($fila['Asignatura'])." - Grupo ".$fila['Grupo']."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div> <br>

                            <div class="form-group">
                                <label for="cuatrimestre" class="col-md-4 control-label">Unidad:</label>
                                <div class="col-md-8">
                                    <select class="form-control" id="unidad" name="unidad" required>
                                        <option value="Unidad I">Unidad I</option>
                                        <option value="Unidad II">Unidad II</option>
                                        <option value="Unidad III">Unidad III</option>
                                        <option value="Unidad IV">Unidad IV</option>
                                        <option value="Unidad V">Unidad V</option>
                                        <option value="Unidad VI">Unidad VI</option>
                                    </select>
                                </div>
                            </div> <br>

                            <div class="form-group">
                                <label for="carnet" class="col-md-4 control-label">Descripción Unidad:</label>
                                <div class="col-md-8">
                                    <textarea name="descripcionU" id="descripcionU" required class="form-control" rows="2"></textarea>
                                </div>
                            </div> <br>

                            <div class="form-group">
                                <label for="carnet" class="col-md-4 control-label">Tarea:</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="tarea" name="tarea" required maxlength="50">
                                </div>
                            </div> <br>

                            <div class="form-group">
                                <label for="carnet" class="col-md-4 control-label">Descripción Tarea:</label>
                                <div class="col-md-8">
                                    <textarea name="descripcionT" id="descripcionT" required class="form-control" rows="2"></textarea>
                                </div>
                            </div> <br>

                            <div class="form-group">
                                <label for="carnet" class="col-md-4 control-label">Fecha Presentación:</label>
                                <div class="col-md-8">
                                    <input type="datetime-local" class="form-control" name="fecha" id="fecha" required>
                                </div>
                            </div> <br>

                            <div class="form-group">
                                <label for="carnet" class="col-md-4 control-label">Código Tarea:</label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="codigo" id="codigo" required maxlength="50">
                                </div>
                            </div> <br>

                            <div class="form-group">
                                <label for="archivo" class="col-md-4 control-label">Adjuntar Documento:</label>
                                <div class="col-md-8">
                                    <input type="file" class="form-control" name="archivo" id="archivo" accept=".pdf,.doc,.docx">
                                </div>
                            </div> 
                            <br>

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
    <?php include('../includes/footer.php'); ?>

    <?php if (isset($_GET['editado']) && $_GET['editado'] == 1): ?>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        swal({
            title: "¡Éxito!",
            text: "Planificación actualizada correctamente",
            icon: "success",
            button: "Aceptar"
        });
    </script>
<?php elseif (isset($_GET['error']) && $_GET['error'] == 1): ?>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        swal({
            title: "¡Error!",
            text: "Hubo un problema al actualizar la planificación",
            icon: "error",
            button: "Aceptar"
        });
    </script>
<?php endif; ?>
</body>
</html>