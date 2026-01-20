<?php
session_start();
include '../../admin/conexion.php';

if (isset($_SESSION['NombreUsuario']) && $_SESSION["NivelUsuario"] == 2) {
    $user = $_SESSION['NombreUsuario'];
    $codigoDocente = $_SESSION["Codigo"];

    // Procesamiento del formulario
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editar'])) {
        $descripcion = htmlspecialchars($_POST['descripcion']);
        $codigoNuevo = intval($_POST['codigo']);
        $idGrupo = intval($_POST['idGrupo']);
        $CodigoMaterial = intval($_POST['codigo_original']);

        // Obtener el nombre anterior del archivo
        $consultaArchivo = $conexion->query("SELECT Archivo FROM material_didactico WHERE CodigoMaterial = $CodigoMaterial");
        $row = $consultaArchivo->fetch_assoc();
        $archivo_nombre = $row['Archivo'];

        // Si se sube un nuevo archivo
        if (!empty($_FILES['archivo']['name'])) {
            $archivo_nombre = basename($_FILES['archivo']['name']);
            $archivo_temp = $_FILES['archivo']['tmp_name'];
            $ruta = "../../docentes/material_didactico/pdf/archivos/" . $archivo_nombre;
            
            // Eliminar archivo anterior si existe
            if(!empty($row['Archivo']) && file_exists("../../docentes/material_didactico/pdf/archivos/".$row['Archivo'])) {
                unlink("../../docentes/material_didactico/pdf/archivos/".$row['Archivo']);
            }
            
            move_uploaded_file($archivo_temp, $ruta);
        }

        // Actualización con grupo
       $update = $conexion->query("UPDATE material_didactico 
    SET Descripcion = '$descripcion', 
        Archivo = '$archivo_nombre', 
        CodigoMaterial = '$codigoNuevo', 
        idNumeroAsignacion = $idGrupo
    WHERE CodigoMaterial = $CodigoMaterial");

            if ($update) {
                header("Location: editar_material.php?id=$CodigoMaterial&editado=1");
                exit;
            }else {
            echo "<script>
                swal({
                    title: 'Error',
                    text: 'Error al actualizar: ".addslashes($conexion->error)."',
                    type: 'error'
                });
            </script>";
        }
    }

    // Obtener datos del material si hay ID
    $material = ['Descripcion' => '', 'Archivo' => '', 'CodigoMaterial' => '', 'idGrupo' => ''];
    if (isset($_GET['id'])) {
        $CodigoMaterial = intval($_GET['id']);
        $resultado = $conexion->query("SELECT * FROM material_didactico WHERE CodigoMaterial = $CodigoMaterial");
        if ($resultado && $resultado->num_rows > 0) {
            $material = $resultado->fetch_assoc();
        } else {
            echo "<script>
                swal({
                    title: 'Error',
                    text: 'No se encontraron datos para este material',
                    type: 'error'
                }, function() {
                    window.location.href = '../material_didactico.php';
                });
            </script>";
            exit;
        }
    }

    // Consulta para obtener los grupos asignados al docente
    $consultaGrupos = $conexion->query("
        SELECT g.idGrupo, g.NombreGrupo 
        FROM grupos g
        JOIN asignaciones a ON g.idGrupo = a.idGrupo
        WHERE a.idDocente = $codigoDocente
        GROUP BY g.idGrupo
        ORDER BY g.NombreGrupo
    ");

    $foto = '';
    $consultaD = $conexion->query("SELECT Foto FROM docentes WHERE idDocente = $codigoDocente");
    if ($fila = $consultaD->fetch_assoc()) {
        $foto = $fila['Foto'];
    }

    $docente = '';
    $consultaD2 = $conexion->query("SELECT CONCAT(NombresDocente, ' ', ApellidosDocente) AS Docente FROM docentes WHERE idDocente = $codigoDocente");
    if ($fila2 = $consultaD2->fetch_assoc()) {
        $docente = $fila2['Docente'];
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Editar Material Didáctico</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/estilo.css" rel="stylesheet">
    <script src="../js/jquery-1.10.2.js"></script>
    <link rel="stylesheet" type="text/css" href="../alertas/sweetalert.css">
    <script src="../alertas/sweetalert.min.js"></script>
    <style>
        .file-box {
            border: 1px solid #ccc;
            padding: 10px;
            background-color: #f9f9f9;
            margin-top: 5px;
            font-size: 14px;
            color: #333;
        }
        .panel-primary {
            border-color: #337ab7;
        }
        .panel-heading {
            background-color: #337ab7 !important;
            color: white !important;
        }
    </style>
</head>
<body>

<?php include '../menu_inicio_docente.php'; ?>
<br><br><br><br><br><br>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="col-md-3"><img src="../../" width="80" height="80" class="img-responsive"></div>
            <div class="col-md-6"><img src="../../imagenes/banerDoc.png" class="img-responsive"></div>
            <div class="col-md-3">
                <img class="img-responsive img-circle" src="<?php echo '../'.$foto; ?>" width="50px" height="50px">
                <h5><i class="fa fa-circle fa-stack-1x fa-inverse" style="color:green; text-align: left;"></i><b> &nbsp; Online: </b><?php echo $user; ?></h5>
            </div>
        </div>
        <div class="col-lg-12">
            <ol class="breadcrumb">
                <li><a href="../../index.php">Inicio</a></li>
                <li><a href="../docentes.php">Docentes</a></li>
                <li><a href="../material_didactico.php">Material Didactico</a></li>
                <li class="active">Editar Material</li>
            </ol>
        </div>
    </div>

    <div class="row">
        <?php include '../../docentes/menu_docente.php'; ?>
        <div class="col-md-9">
            <div class="containe">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <center><h4><b>Editar Material Didáctico</b></h4></center>
                    </div>
                    <div class="panel-body">
                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                            <input type="hidden" name="codigo_original" value="<?php echo htmlspecialchars($material['CodigoMaterial']); ?>">
                            
                           <div class="form-group">
                                <label class="col-md-3 control-label">Grupo:</label>
                                <div class="col-md-9">
                                    <select name="idGrupo" class="form-control" required>
                                        <option value="">Seleccione un grupo</option>
                                        <?php 
                                        if ($consultaGrupos && $consultaGrupos->num_rows > 0) {
                                            while($fila = $consultaGrupos->fetch_assoc()) {
                                                $selected = ($fila['idGrupo'] == $material['idNumeroAsignacion']) ? 'selected' : '';
                                                echo "<option value='{$fila['idGrupo']}' $selected>{$fila['NombreGrupo']}</option>";
                                            }
                                        } else {
                                            echo "<option value='' disabled>No tiene grupos asignados</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-3 control-label">Descripción:</label>
                                <div class="col-md-9">
                                    <input type="text" name="descripcion" class="form-control" value="<?php echo htmlspecialchars($material['Descripcion']); ?>" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="col-md-3 control-label">Archivo:</label>
                                <div class="col-md-9">
                                    <input type="file" name="archivo" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx">
                                    <div class="file-box">
                                        <small>Archivo actual: <?php echo !empty($material['Archivo']) ? htmlspecialchars($material['Archivo']) : 'Ningún archivo subido'; ?></small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label class="col-md-3 control-label">Código Material:</label>
                                <div class="col-md-9">
                                    <input type="number" name="codigo" class="form-control" value="<?php echo htmlspecialchars($material['CodigoMaterial']); ?>" required>
                                </div>
                            </div>
                            
                            <div class="form-group text-center">
                                <button type="submit" name="editar" class="btn btn-success">
                                    <i class="fa fa-save"></i> Actualizar
                                </button>
                                <a href="../material_didactico.php" class="btn btn-primary">
                                    <i class="fa fa-arrow-left"></i> Volver al Listado
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Validación del formulario
    $('form').submit(function(e) {
        var grupo = $('select[name="idGrupo"]').val();
        
        if(grupo === "") {
            swal("Error", "Debe seleccionar un grupo", "error");
            e.preventDefault();
            return false;
        }
        
        return true;
    });
});
</script>

<?php if (isset($_GET['editado']) && $_GET['editado'] == 1): ?>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    swal({
        title: "¡Éxito!",
        text: "Material actualizado correctamente",
        icon: "success",
        button: "Aceptar"
    }).then(function() {
        window.location.href = "../../docentes/material_didactico.php";
    });
</script>
<?php endif; ?>



</body>
</html>

<?php
} else {
    echo '<script>
        swal({
            title: "Acceso denegado",
            text: "No tienes permiso para acceder a esta página",
            type: "error"
        }, function() {
            window.location.href = "../../login.php";
        });
    </script>';
}
?>