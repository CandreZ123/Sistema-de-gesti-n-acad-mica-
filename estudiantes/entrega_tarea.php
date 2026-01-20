<?php
session_start();
include '../admin/conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 3) {
        $user = $_SESSION['NombreUsuario'];
        $codigo = $_SESSION["Codigo"];
        
        // Obtener información del estudiante
        $consulta = mysqli_query($conexion, "SELECT Foto FROM estudiantes WHERE idEstudiante = '$codigo'");
        $foto = mysqli_fetch_assoc($consulta)['Foto'];
        
        $consulta2 = mysqli_query($conexion, "SELECT CONCAT(NombresEstudiante, ' ', ApellidosEstudiante) AS Estudiante FROM estudiantes WHERE idEstudiante = '$codigo'");
        $estudiante = mysqli_fetch_assoc($consulta2)['Estudiante'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ITST Entrega Tarea</title>
    <link rel="shortcut icon" href="../imagenes/favicon.ico" type="image/x-icon">
    <link href="../admin/css/bootstrap.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <style>
        .profesor-count {
            background-color: #f8f9fa;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .profesor-count h5 {
            color: #007bff;
            margin-bottom: 15px;
        }
        .profesor-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .total-count {
            font-weight: bold;
            color: #28a745;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
        .alert-debug {
            font-size: 0.9em;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <?php include('menu_inicio_estudiante.php'); ?>
    <br><br><br><br><br><br>
    <div class="container" >
      
        <div class="row">
            <div class="col-md-3">
                <img src="../imagenes/" width="80" height="80" class="img-responsive">
            </div>
            <div class="col-md-6">
                <img src="../imagenes/Estudi.png" class="img-responsive">
            </div>
           <div class="col-md-3">
                    <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                    <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
                </div> 
            </div>

        <ol class="breadcrumb">
            <li><a href="../index.php">Inicio</a></li>
            <li><a href="estudiantes.php">Estudiantes</a></li>
            <li class="active">Entrega de Tareas</li>
        </ol>

        <div class="row">
            <?php include('menu_estudiante.php'); ?>

            <div class="col-md-9">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <center><h4><b>Mis Tareas Entregadas</b></h4></center>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-3"><h4>Buscar Tarea:</h4></div>
                            <div class="col-md-4">
                                <input type="text" name="s" id="bs-prod" class="form-control" placeholder="Buscar">
                            </div>
                            <div class="col-md-5">
                                <a href="subirTarea.php" class="btn btn-success">
                                    <i class="glyphicon glyphicon-plus"></i> Nueva Tarea
                                </a>
                            </div>
                        </div>
                        <br>

                        <div class="registros" id="agrega-registros"></div>

                        <div class="row">
                            <div class="col-md-6">
                                <center>
                                    <ul class="pagination" id="pagination"></ul>
                                </center>
                            </div>
                        </div>

                        <!-- SECCIÓN DE CONTEO POR PROFESOR -->
                        <div class="profesor-count">
                            <h5><i class="fa fa-users"></i> Tareas enviadas por profesor:</h5>
                            <?php
                            // CONSULTA PRINCIPAL MEJORADA
                            $query = "SELECT 
                            d.idDocente, 
                            CONCAT(d.NombresDocente, ' ', d.ApellidosDocente) AS profesor,
                            a.NombreAsignatura,
                            COUNT(DISTINCT et.idEntregaTareas) AS total
                            FROM entrega_tareas et
                            INNER JOIN asignaturas a ON et.idAsignatura = a.idAsignatura
                            INNER JOIN asignaciones asig ON a.idAsignatura = asig.idAsignatura
                            INNER JOIN docentes d ON asig.idDocente = d.idDocente
                            WHERE et.idEstudiante = '$codigo'
                            GROUP BY d.idDocente, a.NombreAsignatura
                            ORDER BY profesor
                            ";
                            
                            $result = mysqli_query($conexion, $query);
                            
                            if($result && mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo '<div class="profesor-item">';
                                    echo '<span>'.$row['profesor'].' <small>('.$row['NombreAsignatura'].')</small></span>';
                                    echo '<span class="badge badge-primary">'.$row['total'].'</span>';
                                    echo '</div>';
                                }
                                
                                // Total general
                                $totalQuery = "SELECT COUNT(*) AS total FROM entrega_tareas WHERE idEstudiante = '$codigo'";
                                $totalResult = mysqli_query($conexion, $totalQuery);
                                $total = mysqli_fetch_assoc($totalResult)['total'];
                                
                                echo '<div class="total-count">';
                                echo '<i class="fa fa-check-circle"></i> Total de tareas enviadas: '.$total;
                                echo '</div>';
                            } else {
                                echo '<div class="alert alert-info">No se encontraron tareas con relaciones completas</div>';
                                
                                // DEPURACIÓN - Mostrar qué tareas existen pero no se están contando
                                $debugQuery = "SELECT 
                                                et.idEntregaTareas,
                                                a.NombreAsignatura,
                                                et.fecha_entrega
                                              FROM entrega_tareas et
                                              LEFT JOIN asignaturas a ON et.idAsignatura = a.idAsignatura
                                              WHERE et.idEstudiante = '$codigo'";
                                
                                $debugResult = mysqli_query($conexion, $debugQuery);
                                
                                if(mysqli_num_rows($debugResult) > 0) {
                                    echo '<div class="alert alert-warning alert-debug">';
                                    echo '<h6><i class="fa fa-bug"></i> Datos para depuración:</h6>';
                                    echo '<p>Se encontraron estas tareas pero no se pudo relacionar con profesores:</p>';
                                    echo '<ul>';
                                    while($debugRow = mysqli_fetch_assoc($debugResult)) {
                                        echo '<li>Tarea #'.$debugRow['idEntregaTareas'].' - '.$debugRow['NombreAsignatura'].' ('.$debugRow['fecha_entrega'].')</li>';
                                    }
                                    echo '</ul>';
                                    echo '<p class="small">Verifica que existan asignaciones para estas asignaturas.</p>';
                                    echo '</div>';
                                }
                                
                                if(!$result) {
                                    echo '<div class="alert alert-danger">Error: '.mysqli_error($conexion).'</div>';
                                }
                            }
                            ?>
                        </div>
                        <!-- FIN SECCIÓN DE CONTEO -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/jquery.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script>
    $(document).ready(function(){
        // Función para cargar tareas
        function loadTasks() {
            $.ajax({
                url: 'cargar_tareas.php',
                type: 'POST',
                data: { codigo: '<?= $codigo ?>' },
                success: function(data) {
                    $('#agrega-registros').html(data);
                }
            });
        }
        
        // Cargar tareas al inicio
        loadTasks();
        
        // Función de búsqueda
        $('#bs-prod').keyup(function(){
            var search = $(this).val();
            $.ajax({
               url: 'entrega_tareas/busca_tarea.php',
                type: 'POST',
                data: { search: search, codigo: '<?= $codigo ?>' },
                success: function(data) {
                    $('#agrega-registros').html(data);
                }
            });
        });
    });
    </script>
    <script>
    // Delegación de evento para el botón eliminar, incluso después de AJAX
        $(document).on('click', '.btn-eliminar', function(e){
            e.preventDefault();
            var id = $(this).data('id');
            if (confirm('¿Está seguro de eliminar este registro?')) {
                $.ajax({
                    type: 'POST',
                    url: 'entrega_tareas/elimina_tarea.php',
                    data: { id: id },
                    success: function(data){
                        $('#agrega-registros').html(data); // Recarga la lista
                    }
                });
            }
        });
</script>

</body>
</html>
<?php
    } else {
        echo '<script>alert("No tienes permisos para acceder a esta página."); window.location="../login.php";</script>';
    }
} else {
    echo '<script>window.location="../login.php";</script>';
}
?>