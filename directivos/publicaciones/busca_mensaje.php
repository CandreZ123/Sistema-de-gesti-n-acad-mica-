<?php
include($_SERVER['DOCUMENT_ROOT'] . '/Proyecto SIAD/admin/conexion.php');

// Debug (remover después)
error_log("Dato recibido: " . print_r($_POST, true));

if(empty($_POST['dato'])) {
    echo '<tr><td colspan="7">🔎 Ingrese un término de búsqueda</td></tr>';
    exit;
}

$dato = "%".trim($_POST['dato'])."%";

// Consulta mejorada
$sql = "SELECT p.*, u.nombre as autor 
        FROM publicaciones p
        LEFT JOIN usuarios u ON p.usuario_id = u.id
        WHERE p.titulo LIKE ? OR p.contenido LIKE ?
        ORDER BY p.fecha DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $dato, $dato);
$stmt->execute();
$resultado = $stmt->get_result();

if($resultado->num_rows > 0) {
    while($fila = $resultado->fetch_assoc()) {
        echo '<tr>
                <td>'.htmlspecialchars($fila['autor'] ?? 'Anónimo').'</td>
                <td>'.htmlspecialchars($fila['titulo']).'</td>
                <td>'.substr(htmlspecialchars($fila['contenido']), 0, 50).'...</td>
                <td>'.htmlspecialchars($fila['tipo']).'</td>
                <td>'.date('d/m/Y H:i', strtotime($fila['fecha'])).'</td>
                <td>'.($fila['archivo'] ? 
                    '<a href="'.$fila['archivo'].'" target="_blank">📁</a>' : 
                    '--').'</td>
                <td>
                    <button class="btn btn-sm btn-danger btn-eliminar" 
                            data-id="'.$fila['id'].'">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
              </tr>';
    }
} else {
    echo '<tr><td colspan="7">❌ No se encontraron publicaciones para "'
         .htmlspecialchars(trim($_POST['dato'])).'"</td></tr>';
}

$stmt->close();
$conexion->close();
?>