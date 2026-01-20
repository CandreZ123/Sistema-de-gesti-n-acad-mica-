<?php
session_start();
include '../admin/conexion.php';

if (isset($_SESSION['NombreUsuario']) && $_SESSION["NivelUsuario"] == 4) {
    $user = $_SESSION['NombreUsuario'];
    $codigo = $_SESSION["Codigo"];

    // Obtener datos del directivo
    $consulta = $conexion->query("SELECT Foto FROM directivos WHERE idDirectivo = $codigo");
    $foto = ($fila = $consulta->fetch_assoc()) ? $fila['Foto'] : '';

    $consulta2 = $conexion->query("SELECT CONCAT(NombresDirectivo, ' ', ApellidosDirectivo) AS Directivo FROM directivos WHERE idDirectivo = $codigo");
    $directivo = ($fila2 = $consulta2->fetch_assoc()) ? $fila2['Directivo'] : '';

    // Obtener carreras para el filtro
    $carreras = $conexion->query("SELECT idCarrera, NombreCarrera FROM carreras ORDER BY NombreCarrera");

    // Obtener grupos para el filtro (si se selecciona una carrera)
    $grupos = [];
        if (isset($_GET['carrera'])) {
        $carreraSeleccionada = $conexion->real_escape_string($_GET['carrera']);
        // Consulta mejorada para obtener grupos directamente asociados a la carrera
        $gruposQuery = $conexion->query("
            SELECT g.idGrupo, g.NombreGrupo 
            FROM grupos g
            INNER JOIN asignaturas a ON a.IdGrupo = g.idGrupo
            WHERE a.IdCarrera = '$carreraSeleccionada' 
            GROUP BY g.idGrupo
            ORDER BY g.NombreGrupo
        ");
        
        if ($gruposQuery) {
            while ($grupo = $gruposQuery->fetch_assoc()) {
                $grupos[] = $grupo;
            }
        } else {
            error_log("Error al obtener grupos: " . $conexion->error);
        }
    }

    // Filtros
    $filtroCarrera = isset($_GET['carrera']) ? $conexion->real_escape_string($_GET['carrera']) : '';
    $filtroGrupo = isset($_GET['grupo']) ? $conexion->real_escape_string($_GET['grupo']) : '';

    // Construir condiciones WHERE
    $condiciones = [];
    if (!empty($filtroCarrera)) {
        $condiciones[] = "a.IdCarrera = '$filtroCarrera'";
    }
    if (!empty($filtroGrupo)) {
        $condiciones[] = "a.IdGrupo = '$filtroGrupo'";
    }
    $condicion = !empty($condiciones) ? "WHERE " . implode(" AND ", $condiciones) : '';

    // Consulta mejorada de promedios
    $consultaPromedios = $conexion->query("
        SELECT 
            a.idAsignatura,
            a.NombreAsignatura, 
            g.NombreGrupo,
            ROUND(AVG(i.puntaje), 2) AS Promedio,
            COUNT(i.id) AS TotalEvaluaciones,
            MIN(i.puntaje) AS Minimo,
            MAX(i.puntaje) AS Maximo,
            COUNT(CASE WHEN i.puntaje < 3.0 THEN 1 END) AS Bajos,
            COUNT(CASE WHEN i.puntaje >= 3.0 AND i.puntaje < 4.0 THEN 1 END) AS Medios,
            COUNT(CASE WHEN i.puntaje >= 4.0 THEN 1 END) AS Altos
        FROM informe_evaluativo i
        INNER JOIN asignaturas a ON a.idAsignatura = i.asignatura_id
        LEFT JOIN grupos g ON g.idGrupo = a.IdGrupo
        $condicion
        GROUP BY a.idAsignatura, a.NombreAsignatura, g.NombreGrupo
        HAVING COUNT(i.id) > 0
        ORDER BY g.NombreGrupo, a.NombreAsignatura
    ");

    $asignaturas = [];
    $promedios = [];
    $analisis = [];
    $datosDetallados = [];
    $totalAsignaturas = 0;
    $totalEvaluaciones = 0;

    while ($fila = $consultaPromedios->fetch_assoc()) {
        $totalAsignaturas++;
        $totalEvaluaciones += $fila['TotalEvaluaciones'];
        
        $nombreAsignatura = $fila['NombreAsignatura'];
        if (!empty($fila['NombreGrupo'])) {
            $nombreAsignatura .= " ({$fila['NombreGrupo']})";
        }
        
        $asignaturas[] = $nombreAsignatura;
        $promedios[] = $fila['Promedio'];
        
        // Análisis más detallado
        $porcentajeBajos = $fila['TotalEvaluaciones'] > 0 ? round(($fila['Bajos'] / $fila['TotalEvaluaciones']) * 100, 2) : 0;
        $porcentajeAltos = $fila['TotalEvaluaciones'] > 0 ? round(($fila['Altos'] / $fila['TotalEvaluaciones']) * 100, 2) : 0;
        
        $clasePromedio = "";
        if ($fila['Promedio'] >= 4.0) {
            $clasePromedio = "alta";
            $icono = "✔";
            $mensaje = "La asignatura <b>{$nombreAsignatura}</b> tiene un excelente promedio de {$fila['Promedio']}.";
        } elseif ($fila['Promedio'] < 3.0) {
            $clasePromedio = "baja";
            $icono = "⚠";
            $mensaje = "La asignatura <b>{$nombreAsignatura}</b> presenta un promedio bajo de {$fila['Promedio']} ({$porcentajeBajos}% de notas bajas).";
        } else {
            $clasePromedio = "media";
            $icono = "➤";
            $mensaje = "La asignatura <b>{$nombreAsignatura}</b> tiene un promedio moderado de {$fila['Promedio']}.";
        }
        
        $analisis[] = [
            'clase' => $clasePromedio,
            'icono' => $icono,
            'mensaje' => $mensaje,
            'detalle' => "Rango: {$fila['Minimo']} - {$fila['Maximo']}, Evaluaciones: {$fila['TotalEvaluaciones']}"
        ];
        
        $datosDetallados[] = $fila;
    }
    
    // Calcular promedio general si hay datos
    $promedioGeneral = 0;
    if ($totalAsignaturas > 0) {
        $sumaPromedios = array_sum($promedios);
        $promedioGeneral = round($sumaPromedios / $totalAsignaturas, 2);
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>ITST Promedio por Asignaturas</title>
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="../css/modern-business.css" rel="stylesheet">
    <link href="../font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../imagenes/Logo_ITST.png">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .analisis-alta { color: #28a745; }
        .analisis-media { color: #ffc107; }
        .analisis-baja { color: #dc3545; }
        .card-header { font-weight: bold; }
        .stats-card { margin-bottom: 20px; }
        .scrollable-table {
            max-height: 400px;
            overflow-y: auto;
        }
        .loading-groups {
            display: none;
            color: #6c757d;
            font-style: italic;
        }
    </style>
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
                <li class="active">Promedio por Asignatura</li>
            </ol>
        </div>

        <?php include('menu_directivo.php'); ?>

        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h3>Directivo conectado: <b style="color:green;"><?php echo $directivo; ?></b></h3>
                </div>
                <div class="card-body">
                    <p>En esta sección usted podrá visualizar los promedios por asignatura con diferentes filtros.</p>
                    
                    <!-- Filtros -->
                    <form method="GET" class="form-horizontal" id="filtroForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="carrera">Grado:</label>
                                    <select name="carrera" id="carrera" class="form-control" required>
                                        <option value="">Seleccione un grado</option>
                                        <?php while ($row = $carreras->fetch_assoc()): ?>
                                            <option value="<?php echo $row['idCarrera']; ?>" <?php if ($filtroCarrera == $row['idCarrera']) echo 'selected'; ?>>
                                                <?php echo $row['NombreCarrera']; ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="grupo">Grupo:</label>
                                    <select name="grupo" id="grupo" class="form-control" <?= empty($grupos) ? 'disabled' : '' ?>>
                                        <option value="">Todos los grupos</option>
                                        <?php foreach ($grupos as $grupo): ?>
                                            <option value="<?php echo $grupo['idGrupo']; ?>" <?php if ($filtroGrupo == $grupo['idGrupo']) echo 'selected'; ?>>
                                                <?php echo $grupo['NombreGrupo']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <span class="loading-groups" id="loadingGroups">Cargando grupos...</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-filter"></i> Filtrar
                                </button>
                                <a href="?" class="btn btn-default">
                                    <i class="fa fa-times"></i> Limpiar
                                </a>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Resumen estadístico -->
                    <?php if ($totalAsignaturas > 0): ?>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card stats-card bg-light">
                                <div class="card-body text-center">
                                    <h4><i class="fa fa-book"></i> Asignaturas</h4>
                                    <h2><?php echo $totalAsignaturas; ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card stats-card bg-light">
                                <div class="card-body text-center">
                                    <h4><i class="fa fa-check-circle"></i> Evaluaciones</h4>
                                    <h2><?php echo $totalEvaluaciones; ?></h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card stats-card bg-light">
                                <div class="card-body text-center">
                                    <h4><i class="fa fa-chart-line"></i> Promedio General</h4>
                                    <h2><?php echo $promedioGeneral; ?></h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Gráfico -->
                    <div class="panel panel-default mt-4">
                        <div class="panel-heading text-center">
                            <strong>Promedio por Asignatura</strong>
                        </div>
                        <div class="panel-body">
                            <canvas id="graficoPromedios" height="<?php echo max(100, count($asignaturas) * 20); ?>"></canvas>
                        </div>
                    </div>
                    
                    <!-- Análisis -->
                    <div class="panel panel-default mt-4">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <i class="fa fa-chart-pie"></i> Análisis Detallado
                            </h4>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4>Resumen por Asignatura:</h4>
                                    <ul class="list-group">
                                        <?php foreach ($analisis as $item): ?>
                                        <li class="list-group-item analisis-<?php echo $item['clase']; ?>">
                                            <?php echo $item['icono']; ?> <?php echo $item['mensaje']; ?>
                                            <small class="text-muted d-block"><?php echo $item['detalle']; ?></small>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h4>Distribución de Promedios:</h4>
                                    <canvas id="graficoDistribucion" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tabla detallada -->
                    <div class="panel panel-default mt-4">
                        <div class="panel-heading">
                            <h4 class="panel-title">
                                <i class="fa fa-table"></i> Datos Detallados
                            </h4>
                        </div>
                        <div class="panel-body scrollable-table">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Asignatura</th>
                                        <th>Grupo</th>
                                        <th>Promedio</th>
                                        <th>Evaluaciones</th>
                                        <th>Mínimo</th>
                                        <th>Máximo</th>
                                        <th>Bajos (&lt;3)</th>
                                        <th>Medios (3-4)</th>
                                        <th>Altos (>=4)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($datosDetallados as $dato): ?>
                                    <tr>
                                        <td><?php echo $dato['NombreAsignatura']; ?></td>
                                        <td><?php echo $dato['NombreGrupo'] ?? '-'; ?></td>
                                        <td><?php echo $dato['Promedio']; ?></td>
                                        <td><?php echo $dato['TotalEvaluaciones']; ?></td>
                                        <td><?php echo $dato['Minimo']; ?></td>
                                        <td><?php echo $dato['Maximo']; ?></td>
                                        <td><?php echo $dato['Bajos']; ?></td>
                                        <td><?php echo $dato['Medios']; ?></td>
                                        <td><?php echo $dato['Altos']; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning mt-4">
                        <i class="fa fa-exclamation-triangle"></i> No se encontraron datos con los filtros seleccionados.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<hr>

<script src="../js/bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    // Cargar grupos dinámicamente al cambiar la carrera
    $('#carrera').change(function() {
        const carreraId = $(this).val();
        const grupoSelect = $('#grupo');
        
        if (carreraId) {
            $('#loadingGroups').show();
            grupoSelect.prop('disabled', true);
            
            $.ajax({
                url: 'cargar_grupos.php',
                type: 'GET',
                data: { carrera_id: carreraId },
                dataType: 'json',
                success: function(data) {
                    grupoSelect.empty().append('<option value="">Todos los grupos</option>');
                    
                    if (data.length > 0) {
                        $.each(data, function(index, grupo) {
                            grupoSelect.append(
                                $('<option></option>').val(grupo.idGrupo).text(grupo.NombreGrupo)
                            );
                        });
                        grupoSelect.prop('disabled', false);
                    } else {
                        grupoSelect.append('<option value="">No hay grupos para este grado</option>');
                    }
                },
                error: function() {
                    grupoSelect.empty().append('<option value="">Error al cargar grupos</option>');
                },
                complete: function() {
                    $('#loadingGroups').hide();
                }
            });
        } else {
            grupoSelect.empty().append('<option value="">Seleccione un grado primero</option>');
            grupoSelect.prop('disabled', true);
        }
    });
    
    <?php if ($totalAsignaturas > 0): ?>
    // Gráfico de barras
    const ctx = document.getElementById('graficoPromedios').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($asignaturas); ?>,
            datasets: [{
                label: 'Promedio',
                data: <?php echo json_encode($promedios); ?>,
                backgroundColor: function(context) {
                    const value = context.raw;
                    if (value >= 4.0) return 'rgba(40, 167, 69, 0.7)';
                    if (value < 3.0) return 'rgba(220, 53, 69, 0.7)';
                    return 'rgba(255, 193, 7, 0.7)';
                },
                borderColor: function(context) {
                    const value = context.raw;
                    if (value >= 4.0) return 'rgba(40, 167, 69, 1)';
                    if (value < 3.0) return 'rgba(220, 53, 69, 1)';
                    return 'rgba(255, 193, 7, 1)';
                },
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            scales: {
                x: {
                    beginAtZero: true,
                    max: 5,
                    ticks: {
                        stepSize: 0.5
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Promedio: ${context.raw}`;
                        }
                    }
                }
            }
        }
    });
    
    // Gráfico de distribución
    const ctxDist = document.getElementById('graficoDistribucion').getContext('2d');
    
    const altos = <?php echo array_sum(array_column($datosDetallados, 'Altos')); ?>;
    const medios = <?php echo array_sum(array_column($datosDetallados, 'Medios')); ?>;
    const bajos = <?php echo array_sum(array_column($datosDetallados, 'Bajos')); ?>;
    
    new Chart(ctxDist, {
        type: 'doughnut',
        data: {
            labels: ['Altos (>=4)', 'Medios (3-4)', 'Bajos (<3)'],
            datasets: [{
                data: [altos, medios, bajos],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.7)',
                    'rgba(255, 193, 7, 0.7)',
                    'rgba(220, 53, 69, 0.7)'
                ],
                borderColor: [
                    'rgba(40, 167, 69, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = altos + medios + bajos;
                            const value = context.raw;
                            const percentage = Math.round((value / total) * 100);
                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
    <?php endif; ?>
});
</script>

<!--<?php include('../includes/footer.php'); ?> -->
</body>
</html>
<?php
} else {
    echo '<script>alert("No tienes los permisos para acceder a esta página.");</script>';
    echo '<script>window.location="../login.php";</script>';
}
?>