<?php
// Conexión a la base de datos
include '../admin/conexion.php';

// Validar que se haya enviado el grupo_id
if (isset($_GET['grupo_id'])) {
    // Sanitizar valor recibido
    $grupo_id = intval($_GET['grupo_id']);

    // Consulta de estudiantes por grupo
    $consulta = $conexion->query("
        SELECT CarnetEstudiante, NombresEstudiante, ApellidosEstudiante 
        FROM estudiantes 
        WHERE IdGrupo = $grupo_id
        ORDER BY NombresEstudiante
    ");

    // Mostrar resultados
    if ($consulta && $consulta->num_rows > 0) {
        while ($fila = $consulta->fetch_assoc()) {
            $nombre = htmlspecialchars($fila['NombresEstudiante'] . ' ' . $fila['ApellidosEstudiante']);
            $carnet = htmlspecialchars($fila['CarnetEstudiante']);

            echo '<li class="list-group-item">';
            echo '<strong>' . $carnet . ':</strong> ' . $nombre;
            echo '</li>';
        }
    } else {
        echo '<li class="list-group-item text-warning">No hay estudiantes en este grupo.</li>';
    }
} else {
    echo '<li class="list-group-item text-danger">Grupo no especificado.</li>';
}
?>
