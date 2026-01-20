<?php
session_start();
include __DIR__ . "/../../docentes/material_didactico/pdf/config.inc.php";

if (!isset($_SESSION['NombreUsuario']) || $_SESSION['NivelUsuario'] != 3) exit;
$db = new Conect_MySql();
$conn = $db->db_connect_id;
$filtro = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$codEst = $_SESSION['Codigo'];

// 1. Obtener asignaciones
$ids = [];
$sql = "SELECT a.idNumeroAsignacion, m.NombreAsignatura 
        FROM asignaciones a
        JOIN asignaturas m ON a.idAsignatura = m.idAsignatura
        JOIN estudiantes e ON e.idGrupo = a.idGrupo
        WHERE e.idEstudiante = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $codEst);
$stmt->execute();
$res = $stmt->get_result();
$asignaturas = [];
while ($r = $res->fetch_assoc()) {
    $ids[] = $r['idNumeroAsignacion'];
    $asignaturas[$r['idNumeroAsignacion']] = $r['NombreAsignatura'];
}
$stmt->close();

if (empty($ids)) {
    echo "<p>No tienes materiales asignados.</p>";
    exit;
}

// 2. Consulta materiales
$idList = implode(',', $ids);
$sql2 = "SELECT md.*, d.NombresDocente, d.ApellidosDocente
         FROM material_didactico md
         JOIN docentes d ON d.idDocente = md.idDocente
         WHERE md.idNumeroAsignacion IN ($idList)";

if ($filtro !== '') {
    $f = mysqli_real_escape_string($conn, $filtro);
    $sql2 .= " AND (
        md.Descripcion LIKE '%$f%' OR
        md.Archivo LIKE '%$f%' OR
        md.CodigoMaterial LIKE '%$f%' OR
        md.Fecha_subida LIKE '%$f%' OR
        md.idNumeroAsignacion LIKE '%$f%' OR
        md.idDocente LIKE '%$f%'
    )";
}

$sql2 .= " ORDER BY md.Fecha_subida DESC";
$query = $db->execute($sql2);
$total = $db->num_rows($query);

echo "<p class='mb-3'><strong>✅ Total: $total material(es) enviados</strong></p>";

while ($m = $db->fetch_row($query)) {
    $docente = htmlspecialchars($m['NombresDocente'] . ' ' . $m['ApellidosDocente']);
    $asignatura = $asignaturas[$m['idNumeroAsignacion']] ?? 'Asignatura Desconocida';
    $descripcion = htmlspecialchars($m['Descripcion']);
    $fecha = htmlspecialchars($m['Fecha_subida']);
    $archivo = htmlspecialchars($m['Archivo']);
    $linkArchivo = $archivo ? "<a href='/Proyecto%20SIAD/docentes/material_didactico/pdf/archivos/".rawurlencode($archivo)."' target='_blank'>Ver Archivo</a>" : "<span class='text-muted'>No disponible</span>";

    echo "
    <div class='material-item'>
        <h5>📘 Leer</h5>
        <p><strong>Docente:</strong> $docente</p>
        <p><strong>Asignatura:</strong> $asignatura</p>
        <p><strong>Fecha:</strong> $fecha</p>
        <p><strong>Descripción:</strong> $descripcion</p>
        <p><strong>Archivo:</strong> $linkArchivo</p>
    </div>";
}
