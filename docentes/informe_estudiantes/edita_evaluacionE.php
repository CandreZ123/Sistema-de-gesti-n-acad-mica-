<?php
include('../../admin/conexion.php');
session_start();

if (!isset($_SESSION['NombreUsuario']) || $_SESSION["NivelUsuario"] != 2) {
    echo '<script>alert("No tienes permiso para acceder."); window.location="../../login.php";</script>';
    exit;
}

$user   = $_SESSION['NombreUsuario'];
$codigo = $_SESSION["Codigo"]; // idDocente

// Obtener foto del docente
$foto = '';
if ($r = $conexion->query("SELECT Foto FROM docentes WHERE idDocente = $codigo")->fetch_assoc()) {
    $foto = $r['Foto'];
}

// Obtener el ID de informe a editar
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

// Si llegó el POST de edición, actualizar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['pro'] === 'Edicion') {
    $idRegistro   = intval($_POST['id-registro']);
    $observaciones= $conexion->real_escape_string($_POST['observaciones']);
    $estudiante   = intval($_POST['estudiante']);
    $asignatura   = intval($_POST['asignatura']);
    $periodo      = $conexion->real_escape_string($_POST['periodo']);
    $puntaje      = floatval($_POST['puntaje']);
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin    = $_POST['fecha_fin'];

    $sql = "
      UPDATE informe_evaluativo SET
        observaciones = '$observaciones',
        estudiante_id = $estudiante,
        asignatura_id = $asignatura,
        periodo       = '$periodo',
        puntaje       = $puntaje,
        fecha_inicio  = '$fecha_inicio',
        fecha_fin     = '$fecha_fin'
      WHERE id = $idRegistro
    ";
    if (!$conexion->query($sql)) {
        die("Error al actualizar: " . $conexion->error);
    }
    echo "<script>
      alert('Informe evaluativo actualizado correctamente.');
      window.location.href = '/proyecto SIAD/docentes/Informe_Evaluativo.php';
    </script>";
    exit;
}

// Si viene un ID, traemos los datos actuales
if ($id) {
    $stmt = $conexion->prepare("
      SELECT 
        id, observaciones, estudiante_id, asignatura_id,
        periodo, puntaje, fecha_inicio, fecha_fin
      FROM informe_evaluativo
      WHERE id = ?
    ");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    if (!$data) {
        die("No se encontró el informe con ID = $id");
    }
    $stmt->close();

    // Listas para selects
    $estudiantes = $conexion->query("
      SELECT idEstudiante, CONCAT(NombresEstudiante,' ',ApellidosEstudiante) AS nombre
      FROM estudiantes
      ORDER BY nombre
    ");
    $asignaturas = $conexion->query("
      SELECT idAsignatura, NombreAsignatura
      FROM asignaturas
      ORDER BY NombreAsignatura
    ");
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>ITST Editar Informe Evaluativo</title>
  <link rel="shortcut icon" href="../../imagenes/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link href="../css/estilo.css" rel="stylesheet">
</head>
<body>
<?php include '../menu_inicio_docente.php'; ?>
<div class="container">
  <br><br><br><br><br><br>
  <div class="row">
    <div class="col-md-3">
      <img src="../../<?php echo $foto; ?>" class="img-responsive img-circle" width="80">
    </div>
    <div class="col-md-6">
      <img src="../../imagenes/banerDoc.png" class="img-responsive">
    </div>
    <div class="col-md-3 text-right">
      <h5><i class="fa fa-circle fa-stack-1x fa-inverse" style="color:green;"></i> Online: <?php echo htmlspecialchars($user); ?></h5>
    </div>
  </div>
  <ol class="breadcrumb">
    <li><a href="../../index.php">Inicio</a></li>
    <li><a href="../docentes.php">Docentes</a></li>
    <li><a href="../informe_evaluativo.php">Informe Evaluativo</a></li>
    <li class="active">Editar Informe</li>
  </ol>

  <div class="row">
    <?php include '../../docentes/menu_docente.php'; ?>
    <div class="col-md-9">
      <div class="panel panel-primary">
        <div class="panel-heading text-center">
          <h2>Editar Informe Evaluativo del Estudiante</h2>
        </div>
        <div class="panel-body">
          <form class="form-horizontal" method="POST">
            <input type="hidden" name="pro" value="Edicion">
            <input type="hidden" name="id-registro" value="<?php echo $data['id']; ?>">

            <!-- Observaciones -->
            <div class="form-group">
              <label class="col-md-4 control-label">Observaciones:</label>
              <div class="col-md-8">
                <textarea class="form-control" name="observaciones" required><?php echo htmlspecialchars($data['observaciones']); ?></textarea>
              </div>
            </div>

            <!-- Estudiante -->
            <div class="form-group">
              <label class="col-md-4 control-label">Estudiante:</label>
              <div class="col-md-8">
                <select name="estudiante" class="form-control" required>
                  <?php while($fila = $estudiantes->fetch_assoc()): ?>
                    <option value="<?php echo $fila['idEstudiante']; ?>"
                      <?php if($fila['idEstudiante']==$data['estudiante_id']) echo 'selected'; ?>>
                      <?php echo htmlspecialchars($fila['nombre']); ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>

            <!-- Asignatura -->
            <div class="form-group">
              <label class="col-md-4 control-label">Asignatura:</label>
              <div class="col-md-8">
                <select name="asignatura" class="form-control" required>
                  <?php while($fila = $asignaturas->fetch_assoc()): ?>
                    <option value="<?php echo $fila['idAsignatura']; ?>"
                      <?php if($fila['idAsignatura']==$data['asignatura_id']) echo 'selected'; ?>>
                      <?php echo htmlspecialchars($fila['NombreAsignatura']); ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>

            <!-- Periodo -->
            <div class="form-group">
              <label class="col-md-4 control-label">Periodo:</label>
              <div class="col-md-8">
                <input type="text" name="periodo" class="form-control" required
                       value="<?php echo htmlspecialchars($data['periodo']); ?>">
              </div>
            </div>

            <!-- Puntaje -->
            <div class="form-group">
              <label class="col-md-4 control-label">Puntaje:</label>
              <div class="col-md-8">
                <input type="number" name="puntaje" class="form-control" step="0.01" min="0" max="100" required
                       value="<?php echo htmlspecialchars($data['puntaje']); ?>">
              </div>
            </div>

            <!-- Fecha Inicio -->
            <div class="form-group">
              <label class="col-md-4 control-label">Fecha Inicio:</label>
              <div class="col-md-8">
                <input type="date" name="fecha_inicio" class="form-control" required
                       value="<?php echo $data['fecha_inicio']; ?>">
              </div>
            </div>

            <!-- Fecha Fin -->
            <div class="form-group">
              <label class="col-md-4 control-label">Fecha Fin:</label>
              <div class="col-md-8">
                <input type="date" name="fecha_fin" class="form-control" required
                       value="<?php echo $data['fecha_fin']; ?>">
              </div>
            </div>

            <!-- Botones -->
            <div class="form-group">
              <div class="col-md-offset-4 col-md-8">
                <button type="submit" class="btn btn-success">Guardar Cambios</button>
                <a href="/proyecto SIAD/docentes/Informe_Evaluativo.php" class="btn btn-primary">Volver al Listado</a>
              </div>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
