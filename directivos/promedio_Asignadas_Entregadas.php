<?php
session_start();
include '../admin/conexion.php';

if (isset($_SESSION['NombreUsuario']) && $_SESSION["NivelUsuario"] == 4) {
    $user = $_SESSION['NombreUsuario'];
    $codigo = $_SESSION["Codigo"];

    // Foto y nombre del directivo
    $consulta = $conexion->query("SELECT Foto FROM directivos WHERE idDirectivo = $codigo");
    $foto = ($fila = $consulta->fetch_assoc()) ? $fila['Foto'] : '';

    $consulta2 = $conexion->query("SELECT CONCAT(NombresDirectivo, ' ', ApellidosDirectivo) AS Directivo FROM directivos WHERE idDirectivo = $codigo");
    $directivo = ($fila2 = $consulta2->fetch_assoc()) ? $fila2['Directivo'] : '';

    // Carreras (grados)
    $carreras = $conexion->query("SELECT idCarrera, NombreCarrera FROM carreras");

    // Filtros
    $idCarrera = isset($_GET['carrera']) ? $conexion->real_escape_string($_GET['carrera']) : '';
    $idAsignatura = isset($_GET['asignatura']) ? $conexion->real_escape_string($_GET['asignatura']) : '';

    // Asignaturas con grupo
    $asignaturas = $conexion->query("
        SELECT a.idAsignatura, CONCAT(a.NombreAsignatura, ' - ', g.NombreGrupo) AS NombreCompleto
        FROM asignaturas a
        INNER JOIN grupos g ON a.IdGrupo = g.idGrupo
        " . (!empty($idCarrera) ? "WHERE a.IdCarrera = '$idCarrera'" : '') . "
        ORDER BY NombreCompleto ASC
    ");

    // Condición dinámica
    $condicion = '1=1';
    if (!empty($idCarrera)) $condicion .= " AND a.IdCarrera = '$idCarrera'";
    if (!empty($idAsignatura)) $condicion .= " AND a.idAsignatura = '$idAsignatura'";

    // Consulta con etiqueta personalizada
    $sql = "
    SELECT 
        CONCAT(a.NombreAsignatura, ' - ', g.NombreGrupo) AS NombreAsignatura,
        IFNULL(tareas.Asignadas, 0) AS Asignadas,
        IFNULL(entregas.Entregadas, 0) AS Entregadas,
        ROUND(IFNULL(entregas.Entregadas, 0) / NULLIF(IFNULL(tareas.Asignadas, 0), 0) * 100, 2) AS Porcentaje
    FROM asignaturas a
    INNER JOIN grupos g ON a.IdGrupo = g.idGrupo
    LEFT JOIN (
        SELECT idAsignatura, COUNT(*) AS Asignadas
        FROM planificacion_tareas
        GROUP BY idAsignatura
    ) AS tareas ON a.idAsignatura = tareas.idAsignatura
    LEFT JOIN (
        SELECT idAsignatura, COUNT(*) AS Entregadas
        FROM entrega_tareas
        GROUP BY idAsignatura
    ) AS entregas ON a.idAsignatura = entregas.idAsignatura
    WHERE $condicion
    AND (IFNULL(tareas.Asignadas, 0) > 0 OR IFNULL(entregas.Entregadas, 0) > 0)
    ORDER BY NombreAsignatura
    ";

    $resultado = $conexion->query($sql);
    $labels = $asignadas = $entregadas = $porcentajes = [];
    $analisis = '';

    if ($resultado) {
        while ($row = $resultado->fetch_assoc()) {
            $labels[] = $row['NombreAsignatura'];
            $asignadas[] = (int)$row['Asignadas'];
            $entregadas[] = (int)$row['Entregadas'];
            $porcentajes[] = (float)$row['Porcentaje'];
        }

        if (!empty($labels)) {
    $analisis = "<ul style='padding-left: 20px; list-style-type: disc;'>";

    for ($i = 0; $i < count($labels); $i++) {
        $nombre = htmlspecialchars($labels[$i]);
        $porcentaje = $porcentajes[$i];

        if ($porcentaje >= 80) {
            $mensaje = "✔ Excelente cumplimiento ({$porcentaje}%)";
        } elseif ($porcentaje >= 50) {
            $mensaje = "➤ Cumplimiento moderado ({$porcentaje}%)";
        } else {
            $mensaje = "⚠ Bajo cumplimiento ({$porcentaje}%)";
        }

        $analisis .= "<li><strong>{$nombre}:</strong> {$mensaje}</li>";
    }
    $analisis .= "</ul>";
} else {
    $analisis = "⚠ No hay datos disponibles para esta selección.";
}
    }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Tareas Entregadas</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../imagenes/Logo_ITST.png">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include('menu_inicio_directivo.php'); ?>
<div class="container"><br><br><br>
    <div class="row">
        <div class="col-lg-12">
            <div class="col-md-3"></div>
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
                <li class="active">Reporte de Tareas</li>
            </ol>
        </div>

        <?php include('menu_directivo.php'); ?>

        <div class="col-md-9">
            <h3>Directivo conectado: <b style="color:green;"><?php echo htmlspecialchars($directivo); ?></b></h3>
            <p>En esta sección usted podrá visualizar las tareas asignadas vs. entregadas, filtradas por grado y asignatura.</p>
            <br>

            <!-- Filtros -->
            <form method="GET" class="form-inline">
                <label for="carrera">Grado:</label>
                <select name="carrera" class="form-control mx-2" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <?php while ($row = $carreras->fetch_assoc()): ?>
                        <option value="<?php echo $row['idCarrera']; ?>" <?php if ($idCarrera == $row['idCarrera']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($row['NombreCarrera']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <label for="asignatura">Asignatura:</label>
                <select name="asignatura" class="form-control mx-2" onchange="this.form.submit()">
                    <option value="">Todas</option>
                    <?php 
                    $asignaturas->data_seek(0);
                    while ($row = $asignaturas->fetch_assoc()): ?>
                        <option value="<?php echo $row['idAsignatura']; ?>" <?php if ($idAsignatura == $row['idAsignatura']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($row['NombreCompleto']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <button type="submit" class="btn btn-primary">Filtrar</button>
            </form>
            <br>

            <div class="panel panel-default">
                <div class="panel-heading text-center"><strong>Tareas Asignadas vs. Entregadas</strong></div>
                <div class="panel-body">
                    <canvas id="graficoTareas" height="100"></canvas><br>
                    <div style="background-color:#f9f9f9; padding:10px; border:1px solid #ccc; border-radius:5px;">
                        <h4>Análisis:</h4>
                        <p><?php echo $analisis; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<hr>
<script src="../js/jquery.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script>
const ctx = document.getElementById('graficoTareas').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [
            {
                label: 'Tareas Asignadas',
                data: <?php echo json_encode($asignadas); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)'
            },
            {
                label: 'Tareas Entregadas',
                data: <?php echo json_encode($entregadas); ?>,
                backgroundColor: 'rgba(75, 192, 192, 0.6)'
            },
            {
                label: '% Entregadas',
                data: <?php echo json_encode($porcentajes); ?>,
                type: 'line',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 2,
                fill: false,
                yAxisID: 'y2'
            }
        ]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Cantidad de tareas'
                }
            },
            y2: {
                beginAtZero: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Porcentaje %'
                },
                grid: {
                    drawOnChartArea: false
                },
                min: 0,
                max: 100
            }
        },
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            tooltip: { mode: 'index', intersect: false }
        }
    }
});
</script>
<?php include('../includes/footer.php'); ?>
</body>
</html>
<?php
} else {
    header("Location: ../index.php");
    exit();
}
?>
