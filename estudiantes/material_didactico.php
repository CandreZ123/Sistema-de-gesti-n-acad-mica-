<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('America/Bogota');
$codigo = $_SESSION["Codigo"];
include __DIR__ . '/../admin/conexion.php';

$tipo = 'materiales';
$ahora = date('Y-m-d H:i:s');

// Verificar si ya hay una entrada para este estudiante y este tipo
$existe = mysqli_query($conexion, "
    SELECT id FROM notificaciones_vistas 
    WHERE estudiante_id = '$codigo' AND tipo = '$tipo'
");

if (mysqli_num_rows($existe) > 0) {
    // Ya existe: actualizamos la visita
    mysqli_query($conexion, "
        UPDATE notificaciones_vistas 
        SET ultima_visita = '$ahora', leido = 1 
        WHERE estudiante_id = '$codigo' AND tipo = '$tipo'
    ");
} else {
    // No existe: insertamos nuevo registro
    mysqli_query($conexion, "
        INSERT INTO notificaciones_vistas (estudiante_id, tipo, ultima_visita, fecha_creacion, contador, leido) 
        VALUES ('$codigo', '$tipo', '$ahora', '$ahora', 0, 1)
    ");
}

if(isset($_SESSION['NombreUsuario']) && $_SESSION["NivelUsuario"] == 3) {
    $user = $_SESSION['NombreUsuario'];
    $codigoEstudiante = $_SESSION["Codigo"];

    // Obtener grupo del estudiante
    $consultaGrupo = mysqli_query($conexion, "SELECT IdGrupo FROM estudiantes WHERE idEstudiante = $codigoEstudiante");
    $grupoEstudiante = mysqli_fetch_assoc($consultaGrupo);
    $idGrupo = $grupoEstudiante['IdGrupo'];

    // Consulta materiales
    $consultaMateriales = mysqli_query($conexion, "
        SELECT 
            md.Descripcion,
            md.Archivo,
            md.Fecha_subida,
            md.CodigoMaterial,
            CONCAT(d.NombresDocente, ' ', d.ApellidosDocente) AS Docente,
            a.NombreAsignatura
        FROM material_didactico md
        JOIN docentes d ON md.idDocente = d.idDocente
        JOIN asignaciones asig ON md.idNumeroAsignacion = asig.idGrupo AND md.idDocente = asig.idDocente
        JOIN asignaturas a ON asig.idAsignatura = a.idAsignatura
        WHERE md.idNumeroAsignacion = $idGrupo
        ORDER BY md.Fecha_subida DESC
    ");

    $totalMateriales = mysqli_num_rows($consultaMateriales);

    // Datos estudiante
    $consultaEstudiante = mysqli_query($conexion, "
        SELECT Foto, CONCAT(NombresEstudiante, ' ', ApellidosEstudiante) AS Estudiante 
        FROM estudiantes WHERE idEstudiante = $codigoEstudiante
    ");
    $datosEstudiante = mysqli_fetch_assoc($consultaEstudiante);
    $foto = $datosEstudiante['Foto'];
    $nombreEstudiante = $datosEstudiante['Estudiante'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Material Didáctico</title>
    <link rel="shortcut icon" href="../imagenes/favicon.ico" type="image/x-icon">
    <link href="../admin/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <style>
        .material-item {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            margin-bottom: 15px;
            padding: 20px;
            transition: transform 0.2s ease-in-out;
        }
        .material-item:hover {
            transform: scale(1.01);
            background-color: #f9f9f9;
        }
        .file-icon {
            font-size: 26px;
            margin-right: 8px;
            color: #2980b9;
        }
    </style>  
</head>
<body>
<?php include('menu_inicio_estudiante.php'); ?>
<br><br><br><br><br><br>

<div class="container">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6"><img src="../imagenes/Estudi.png" class="img-responsive"></div>
        <div class="col-md-3">
            <img class="img-circle" src="<?php echo $foto; ?>" width="50" height="50">
            <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user; ?></h5>
        </div>
    </div>

    <!-- MIGAS DE PAN -->
    <div class="row">
        <div class="col-lg-12">
            <ol class="breadcrumb">
                <li><a href="../index.php">Inicio</a></li>
                <li><a href="estudiantes.php">Estudiantes</a></li>
                <li class="active">Material Didáctico</li>
            </ol>
        </div>
    </div>

    <div class="row">
        <?php include('menu_estudiante.php'); ?>

        <div class="col-md-9">
            <div class="panel panel-primary">
                <div class="panel-heading text-center">
                    <h4><b><i class="fa fa-book"></i> Mis Materiales de Estudio</b></h4>
                </div>
                <div class="panel-body">
                    <div class="row justify-content-center">
                        <div class="col-md-4 text-end"><h4>Buscar Material:</h4></div>
                        <div class="col-md-5">
                            <input type="text" id="bs-prod" class="form-control" placeholder="Buscar por descripción...">
                        </div>
                    </div>
                </div>

                <!-- Contenedor donde se mostrará el resultado -->
                <div id="tabla-materiales"></div>

                <br>

                <div id="agrega-registros">
                    <?php if($totalMateriales > 0): ?>
                        <?php while($material = mysqli_fetch_assoc($consultaMateriales)): ?>
                            <?php 
                                $ext = pathinfo($material['Archivo'], PATHINFO_EXTENSION);
                                $icono = 'fa-file-o';
                                if($ext == 'pdf') $icono = 'fa-file-pdf-o';
                                if(in_array($ext, ['doc', 'docx'])) $icono = 'fa-file-word-o';
                                if(in_array($ext, ['xls', 'xlsx'])) $icono = 'fa-file-excel-o';
                            ?>
                            <div class="material-item">
                                <div class="row">
                                    <div class="col-md-9">
                                        <h4 style="margin-top: 0; color: #2c3e50;">
                                            <i class="fa <?php echo $icono; ?> file-icon"></i>
                                            <strong><?php echo htmlspecialchars($material['Descripcion']); ?></strong>
                                        </h4>
                                        <p><i class="fa fa-user" style="color: #16a085;"></i> <strong>Docente:</strong> <?php echo htmlspecialchars($material['Docente']); ?></p>
                                        <p><i class="fa fa-book" style="color: #8e44ad;"></i> <strong>Asignatura:</strong> <?php echo htmlspecialchars($material['NombreAsignatura']); ?></p>
                                        <p><i class="fa fa-calendar" style="color: #c0392b;"></i> <strong>Fecha:</strong> <?php echo date("d/m/Y", strtotime($material['Fecha_subida'])); ?></p>
                                    </div>
                                    <div class="col-md-3 text-right" style="display: flex; align-items: center; justify-content: flex-end;">
                                        <a href="../docentes/material_didactico/pdf/archivos/<?php echo htmlspecialchars($material['Archivo']); ?>" 
                                           target="_blank" class="btn btn-success btn-sm">
                                           <i class="fa fa-download"></i> Descargar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                        <div class="alert alert-success text-center" style="margin-top: 20px;">
                            <h5><i class="fa fa-check-circle"></i> Total: <?php echo $totalMateriales; ?> material(es) enviados</h5>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <i class="fa fa-info-circle fa-2x"></i><br><br>
                            <h4>No hay materiales didácticos disponibles</h4>
                            <p>Actualmente no hay materiales asignados a tu grupo.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    function buscarMateriales(filtro = '') {
        $.get('busca_material.php', { buscar: filtro }, function(data){
            $("#tabla-materiales").html(data);
        });
    }

    buscarMateriales();

    $("#bs-prod").on("keyup", function(){
        const filtro = $(this).val();
        buscarMateriales(filtro);
    });
});
</script>

<script src="../admin/js/jquery.min.js"></script>
<script src="../admin/js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $("#bs-prod").keyup(function(){
        var searchText = $(this).val().toLowerCase();
        $(".material-item").each(function(){
            var itemText = $(this).text().toLowerCase();
            $(this).toggle(itemText.indexOf(searchText) > -1);
        });
    });
});
</script>

</body>
</html>
<?php
} else {
    header("Location: ../login.php");
    exit();
}
?>
