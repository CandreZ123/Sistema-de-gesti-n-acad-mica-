<?php
include '../admin/conexion.php';
session_start();

if (isset($_SESSION['NombreUsuario']) && $_SESSION["NivelUsuario"] == 3) {
    $codigo = $_SESSION['Codigo'];

    // Obtener grupo del estudiante
    $grupo_query = mysqli_query($conexion, "SELECT idGrupo FROM estudiantes WHERE idEstudiante = '$codigo'");
    $idGrupo = mysqli_fetch_assoc($grupo_query)['idGrupo'];

    // Obtener docentes que han enviado tareas a su grupo
    $query_docentes = "SELECT DISTINCT d.idDocente, d.NombresDocente, d.ApellidosDocente
                       FROM docentes d
                       INNER JOIN planificacion_tareas pt ON d.idDocente = pt.idDocente
                       INNER JOIN asignaciones a ON pt.idAsignatura = a.idAsignatura
                       WHERE a.idGrupo = '$idGrupo'";
    $result_docentes = mysqli_query($conexion, $query_docentes);

    // Foto y nombre del estudiante
    $foto = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT Foto FROM estudiantes WHERE idEstudiante = $codigo"))['Foto'];
    $estudiante = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT CONCAT(NombresEstudiante, ' ', ApellidosEstudiante) AS Estudiante FROM estudiantes WHERE idEstudiante = $codigo"))['Estudiante'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>ITST Subir Tarea</title>
    <link rel="shortcut icon" href="../imagenes/favicon.ico">
    <link href="../admin/css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../alertas/sweetalert.css">
    <script src="../js/jquery-1.10.2.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../alertas/sweetalert.min.js"></script>
</head>
<body>
<?php include('menu_inicio_estudiante.php'); ?>
<br><br><br>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="col-md-3"><img src="../imagenes/logoSIAD.png" width="80" height="80" class="img-responsive"></div>
            <div class="col-md-6"><img src="../imagenes/Estudi.png" class="img-responsive"></div>
            <div class="col-md-3">
                <img class="img-responsive img-circle" src="<?php echo $foto ?>" width="50" height="50">
                <h5><i class="fa fa-circle" style="color:green;"></i> <b>Online:</b> <?php echo $estudiante ?></h5>
            </div>
        </div>
        <div class="col-lg-12">
            <ol class="breadcrumb">
                <li><a href="../index.php">Inicio</a></li>
                <li><a href="estudiantes.php">Estudiantes</a></li>
                <li><a href="entrega_tarea.php">Entrega Tareas</a></li>
                <li class="active">Subir Tarea</li>
            </ol>
        </div>
    </div>

    <div class="row">
        <?php include('menu_estudiante.php'); ?>
        <div class="col-md-9">
            <div class="panel panel-primary">
                <div class="panel-heading text-center"><h4><b>Nueva Entrega de Tarea</b></h4></div>
                <div class="panel-body">
                    <form id="formulario" class="form-group" action="entrega_tareas/recibirSubida.php" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label class="col-md-3 control-label">Descripción:</label>
                            <div class="col-md-9">
                                <textarea class="form-control" name="descripcion" maxlength="200" required></textarea>
                            </div>
                        </div><br><br>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Docente:</label>
                            <div class="col-md-9">
                                <select class="form-control" id="docente" name="docente" required>
                                    <option value="">Seleccione un docente</option>
                                    <?php while ($row = mysqli_fetch_assoc($result_docentes)) {
                                        echo "<option value='{$row['idDocente']}'>{$row['NombresDocente']} {$row['ApellidosDocente']}</option>";
                                    } ?>
                                </select>
                            </div>
                        </div><br>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Asignatura:</label>
                            <div class="col-md-9">
                                <select class="form-control" id="asignatura" name="asignatura" required>
                                    <option value="">Seleccione un docente primero</option>
                                </select>
                            </div>
                        </div><br>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Tarea:</label>
                            <div class="col-md-9">
                                <select class="form-control" id="tarea" name="tarea" required>
                                    <option value="">Seleccione una asignatura primero</option>
                                </select>
                            </div>
                        </div><br>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Archivo:</label>
                            <div class="col-md-9">
                                <input type="file" class="form-control" name="archivo" required>
                            </div>
                        </div><br>

                        <div class="text-center">
                            <input type="submit" value="Entregar Tarea" name="subir" class="btn btn-success" id="reg">
                        </div>
                    </form>
                    <br>
                    <a href="./entrega_tarea.php"><button class="btn btn-primary"><i class="fa fa-arrow-left"></i> Volver al Listado</button></a>
                </div>
            </div>
        </div>
    </div>
    <hr>
</div>
<?php include('../includes/footer.php'); ?>

<script>
// Cargar asignaturas cuando se elige un docente
document.getElementById('docente').addEventListener('change', function () {
    var idDocente = this.value;
    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'obtener_asignaturas.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    xhr.onload = function () {
        document.getElementById('asignatura').innerHTML = this.responseText;
        document.getElementById('tarea').innerHTML = '<option value="">Seleccione una asignatura primero</option>';
    };
    xhr.send('idDocente=' + idDocente + '&idGrupo=<?php echo $idGrupo; ?>');
});

// Cargar tareas vigentes cuando se elige asignatura
document.getElementById('asignatura').addEventListener('change', function () {
    const idAsignatura = this.value;
    const idDocente = document.getElementById('docente').value;

    if (idAsignatura && idDocente) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'obtener_tareas.php', true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhr.onload = function () {
            document.getElementById('tarea').innerHTML = this.responseText;
        };
        xhr.send('idAsignatura=' + idAsignatura + '&idDocente=' + idDocente);
    } else {
        document.getElementById('tarea').innerHTML = '<option value="">Seleccione asignatura</option>';
    }
});
</script>
</body>
</html>
<?php
} else {
    echo '<script>alert("No tienes los permisos para acceder a esta página."); window.location="../login.php";</script>';
}
?>
