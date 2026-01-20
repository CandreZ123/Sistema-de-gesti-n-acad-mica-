<?php
require('../../admin/conexion.php');

header('Content-Type: application/json');

$query = "SELECT idGrupo, NombreGrupo FROM grupos ORDER BY NombreGrupo ASC";
$result = mysqli_query($conexion, $query);

$grupos = [];
while ($row = mysqli_fetch_assoc($result)) {
    $grupos[] = $row;
}

echo json_encode($grupos);
?>

