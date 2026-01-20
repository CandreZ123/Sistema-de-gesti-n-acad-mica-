<?php
session_start();
include '../admin/conexion.php';

if (isset($_SESSION['NombreUsuario']) && $_SESSION["NivelUsuario"] == 4) {
    $user = $_SESSION['NombreUsuario'];
    $codigo = $_SESSION["Codigo"];

    // Obtener foto y nombre del directivo
    $consulta = $conexion->query("SELECT Foto FROM directivos WHERE idDirectivo = $codigo");
    $foto = ($fila = $consulta->fetch_assoc()) ? $fila['Foto'] : '';

    $consulta2 = $conexion->query("SELECT CONCAT(NombresDirectivo, ' ', ApellidosDirectivo) AS Directivo FROM directivos WHERE idDirectivo = $codigo");
    $directivo = ($fila2 = $consulta2->fetch_assoc()) ? $fila2['Directivo'] : '';

    $carreras = $conexion->query("SELECT idCarrera, NombreCarrera FROM carreras");
    $docentes = $conexion->query("SELECT idDocente, CONCAT(NombresDocente, ' ', ApellidosDocente) AS Nombre FROM docentes");

    $idCarrera = isset($_GET['carrera']) ? $conexion->real_escape_string($_GET['carrera']) : '';
    $idAsignatura = isset($_GET['asignatura']) ? $conexion->real_escape_string($_GET['asignatura']) : '';
    $idDocente = isset($_GET['docente']) ? $conexion->real_escape_string($_GET['docente']) : '';

    if (!empty($idCarrera)) {
        $asignaturas = $conexion->query("SELECT idAsignatura, NombreAsignatura FROM asignaturas WHERE IdCarrera = '$idCarrera'");
    } else {
        $asignaturas = $conexion->query("SELECT idAsignatura, NombreAsignatura FROM asignaturas");
    }

    $condicion = '1=1';
if (!empty($idDocente)) {
    $condicion .= " AND d.idDocente = '$idDocente'";
}


    $sql = "
    SELECT 
        d.idDocente,
        CONCAT(d.NombresDocente, ' ', d.ApellidosDocente) AS NombreDocente,
        a.NombreAsignatura,
        COUNT(DISTINCT pt.idPlanificacion) AS TareasAsignadas,
        COUNT(DISTINCT md.CodigoMaterial) AS MaterialEntregado
    FROM docentes d
    LEFT JOIN planificacion_tareas pt ON d.idDocente = pt.idDocente
    LEFT JOIN asignaturas a ON pt.idAsignatura = a.idAsignatura
    LEFT JOIN material_didactico md ON d.idDocente = md.idDocente AND pt.idDocente = md.idDocente

    WHERE $condicion
    GROUP BY d.idDocente, a.NombreAsignatura
    ORDER BY d.NombresDocente, a.NombreAsignatura;
    ";

    $resultado = $conexion->query($sql);

    $datos = [];
    if ($resultado) {
        while ($row = $resultado->fetch_assoc()) {
            $datos[] = $row;
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Promedio Cumplimiento de Docentes</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../imagenes/Logo_ITST.png">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include('menu_inicio_directivo.php'); ?>
<br>
<div class="container">
    <br><br><br>
    <div class="row">
        <div class="col-lg-12">
            <div class="col-md-3"><img src="../" width="80" height="80" class="img-responsive"></div>
            <div class="col-md-6"><img src="../imagenes/Directivos.png" class="img-responsive"></div>
            <div class="col-md-3">
                    <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                    <h5><i class="fa fa-circle" style="color:green;"></i><b> Online:</b> <?php echo $user ?></h5>
            </div>
        </div>
        <div class="col-lg-12">
            <ol class="breadcrumb">
                <li><a href="../index.php">Inicio</a></li>
                <li><a href="directivos.php">Directivos</a></li>
                <li class="active">Promedio Cumplimiento Docentes</li>
            </ol>
        </div>

        <?php include('menu_directivo.php'); ?>

        <div class="col-md-9">
            <h3>Directivo conectado: <b style="color:green;"> <?php echo htmlspecialchars($directivo); ?> </b></h3>
            <p>En esta sección podrá visualizar el promedio de tareas y materiales entregados por cada docente.</p>

            <p><strong>Nota:</strong> El promedio se calcula así: <br>
            Promedio (%) = [ (Tareas entregadas ÷ 3) + (Materiales entregados ÷ 3) ] ÷ 2 × 100 <br>
            Donde 3 es la cantidad esperada de tareas y materiales por periodo.</p>

          <form method="GET" class="form-inline">
    <label for="docente">Seleccione Docente:</label>
    <select name="docente" class="form-control mx-2">
        <option value="">Todos</option>
        <?php 
        $docentes->data_seek(0);
        while ($row = $docentes->fetch_assoc()): ?>
            <option value="<?php echo $row['idDocente']; ?>" <?php if ($idDocente == $row['idDocente']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($row['Nombre']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button type="submit" class="btn btn-primary">Filtrar</button>
</form>

            <br>

            <div class="panel panel-default">
                <div class="panel-heading text-center"><strong>Promedio de Entrega por Docente y Asignatura</strong></div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Docente</th>
                                    <th>Asignatura</th>
                                    <th>Tareas Entregadas</th>
                                    <th>Material Didáctico</th>
                                    <th>Promedio Total (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($datos as $fila):
                                    // Cálculo nuevo del promedio
                                    $promedio = ((($fila['TareasAsignadas'] / 3) + ($fila['MaterialEntregado'] / 3)) / 2) * 100;
                                    // Para que no pase de 100%
                                    if ($promedio > 100) $promedio = 100;
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($fila['NombreDocente']); ?></td>
                                        <td><?php echo htmlspecialchars($fila['NombreAsignatura']); ?></td>
                                        <td><?php echo $fila['TareasAsignadas']; ?></td>
                                        <td><?php echo $fila['MaterialEntregado']; ?></td>
                                        <td><strong><?php echo round($promedio, 2); ?>%</strong></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($datos)): ?>
                                    <tr><td colspan="5" class="text-center">No hay datos para mostrar.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!empty($datos)): ?>
                    <canvas id="grafico" style="max-width: 700px; margin: 0 auto;"></canvas>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
<?php if (!empty($datos)): ?>
    const ctx = document.getElementById('grafico').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_map(fn($f) => $f['NombreDocente'] . ' - ' . $f['NombreAsignatura'], $datos)); ?>,
            datasets: [{
                label: 'Promedio (%)',
                data: <?php
                    echo json_encode(array_map(function($f){
                        $promedio = ((($f['TareasAsignadas'] / 3) + ($f['MaterialEntregado'] / 3)) / 2) * 100;
                        return min(100, round($promedio, 2));
                    }, $datos));
                ?>,
                backgroundColor: 'rgba(75, 192, 192, 0.7)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero:true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Porcentaje (%)'
                    }
                }
            },
            responsive: true,
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: 'Promedio de entrega por docente y asignatura'
                }
            }
        }
    });
<?php endif; ?>
</script>

</body>
</html>
<?php
} else {
    header('Location: ../index.php');
}
?>
