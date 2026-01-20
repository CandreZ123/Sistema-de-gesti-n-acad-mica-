<?php
session_start();
include '../admin/conexion.php';

if(isset($_SESSION['NombreUsuario'])) {
    if ($_SESSION["NivelUsuario"] == 4) {
        $user = $_SESSION['NombreUsuario'];
        $codigo = $_SESSION["Codigo"];

        $consulta = $conexion->query("SELECT Foto FROM directivos WHERE idDirectivo = $codigo");
        $foto = ($fila = $consulta->fetch_array()) ? $fila['Foto'] : '';

        $consulta2 = $conexion->query("SELECT CONCAT(NombresDirectivo, ' ', ApellidosDirectivo) AS Directivo FROM directivos WHERE idDirectivo = $codigo");
        $directivo = ($fila2 = $consulta2->fetch_array()) ? $fila2['Directivo'] : '';

$grupos = mysqli_query($conexion, "SELECT idGrupo, NombreGrupo FROM grupos");

function contarPorEstado($conexion, $grupo_id, $estado) {
    $query = "SELECT COUNT(*) AS total 
              FROM bienestar_emocional be
              INNER JOIN estudiantes e ON be.estudiante_id = e.idEstudiante
              WHERE e.idGrupo = $grupo_id AND be.estado_emocional = '$estado'";
    $resultado = mysqli_query($conexion, $query);
    return mysqli_fetch_assoc($resultado)['total'] ?? 0;
}

function totalEstudiantesGrupo($conexion, $grupo_id) {
    $query = "SELECT COUNT(*) AS total FROM estudiantes WHERE idGrupo = $grupo_id";
    $resultado = mysqli_query($conexion, $query);
    return mysqli_fetch_assoc($resultado)['total'] ?? 0;
}

$labels = [];
$dataBien = [];
$dataRegular = [];
$dataMal = [];

$estadisticas = [];

while ($grupo = mysqli_fetch_assoc($grupos)) {
    $idGrupo = $grupo['idGrupo'];
    $nombreGrupo = $grupo['NombreGrupo'];

    $bien = contarPorEstado($conexion, $idGrupo, 'Bien');
    $regular = contarPorEstado($conexion, $idGrupo, 'Regular');
    $mal = contarPorEstado($conexion, $idGrupo, 'Mal');
    $total = totalEstudiantesGrupo($conexion, $idGrupo);

    $color = 'gris';
    $mensaje = '<span class="label label-default">⚪ Sin respuestas aún</span>';
    $respondidos = $bien + $regular + $mal;

    if ($respondidos > 0) {
        if ($mal >= ($bien + $regular)) {
            $color = 'rojo';
            $mensaje = '<span class="label label-danger mensaje-alerta">🔴 Situación crítica. Intervención urgente.</span>';
        } elseif ($mal > 0 && $mal >= $regular) {
            $color = 'rojo';
            $mensaje = '<span class="label label-danger mensaje-alerta">🔴 Tomar cartas en el asunto.</span>';
        } elseif ($regular >= $bien) {
            $color = 'amarillo';
            $mensaje = '<span class="label label-warning mensaje-alerta">🟠 Observar el grupo con atención.</span>';
        } else {
            $color = 'verde';
            $mensaje = '<span class="label label-success mensaje-alerta">🟢 Grupo emocionalmente estable.</span>';
        }
    }

    $estadisticas[] = [
        'grupo' => $nombreGrupo,
        'bien' => $bien,
        'regular' => $regular,
        'mal' => $mal,
        'total' => $total,
        'color' => $color,
        'mensaje' => $mensaje
    ];

    $labels[] = $nombreGrupo;
    $dataBien[] = $bien;
    $dataRegular[] = $regular;
    $dataMal[] = $mal;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas de Bienestar</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/modern-business.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .semaforo {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
        }
        .verde { background-color: #28a745; }
        .amarillo { background-color: #ffc107; }
        .rojo { background-color: #dc3545; }
        .gris { background-color: #6c757d; }
        .mensaje-alerta { font-weight: bold; }
    </style>
</head>
<body>
<?php include('menu_inicio_directivo.php'); ?>
<br><br><br>
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="col-md-3"><img src="../" width="80" height="80" class="img-responsive"></div>
            <div class="col-md-6"><img src="../imagenes/Directivos.png" class="img-responsive"></div>
            <div class="col-md-3">
                <img class="img-circle" src="<?php echo $foto ?>" width="50" height="50">
                <h5><i class="fa fa-circle" style="color:green;"></i> <b>Online:</b> <?php echo $user ?></h5>
            </div>
        </div>
        <div class="col-lg-12">
            <ol class="breadcrumb">
                <li><a href="../index.php">Inicio</a></li>
                <li><a href="/proyecto SIAD/directivos/directivos.php">Directivos</a></li>
                <li class="active">Estadísticas de bienestar emocional</li>
            </ol>
        </div>

        <?php include('menu_directivo.php'); ?>

        <div class="col-md-9">
            <h3>Directivo conectado: <b style="color:green;"><?php echo $directivo; ?></b></h3>
            <p>En esta sección del sistema, usted podrá consultar las estadísticas relacionadas con el bienestar socioemocional de los estudiantes por grupo y así poder brindar apoyo temprano.</p>

            <h3 class="text-center">📊 Estadísticas de Bienestar Socioemocional por Grupo</h3>
            <br>
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead class="bg-primary" style="color:white;">
                        <tr>
                            <th>Grupo</th>
                            <th>Total Estudiantes</th>
                            <th>Bien <span class="semaforo verde"></span></th>
                            <th>Regular <span class="semaforo amarillo"></span></th>
                            <th>Mal <span class="semaforo rojo"></span></th>
                            <th>Alerta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($estadisticas as $e): ?>
                        <tr>
                            <td><strong><?php echo $e['grupo']; ?></strong></td>
                            <td><?php echo $e['total']; ?></td>
                            <td><?php echo $e['bien']; ?></td>
                            <td><?php echo $e['regular']; ?></td>
                            <td><?php echo $e['mal']; ?></td>
                            <td><span class="semaforo <?php echo $e['color']; ?>"></span> <?php echo $e['mensaje']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Gráfico -->
            <h4 class="text-center">Visualización General del Bienestar por Grupo</h4>
            <canvas id="graficoBienestar" height="130"></canvas>
        </div>
    </div>
</div>

<script src="../js/jquery.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script>
const ctx = document.getElementById('graficoBienestar').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels); ?>,
        datasets: [
            {
                label: 'Bien',
                data: <?= json_encode($dataBien); ?>,
                backgroundColor: '#28a745'
            },
            {
                label: 'Regular',
                data: <?= json_encode($dataRegular); ?>,
                backgroundColor: '#ffc107'
            },
            {
                label: 'Mal',
                data: <?= json_encode($dataMal); ?>,
                backgroundColor: '#dc3545'
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'top' },
            title: { display: true, text: 'Estado emocional por grupo' }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
</body>
</html>
<?php
    } else {
        echo '<script> alert("No tienes los permisos para acceder a esta página.");</script>';
        echo '<script> window.location="../login.php"; </script>';
    }
} else {
    echo '<script> window.location="../login.php"; </script>';
}
?>
