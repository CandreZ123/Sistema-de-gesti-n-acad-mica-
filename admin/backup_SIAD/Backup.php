<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include './Connet.php';

// Verificar conexión
if (!$conexion) {
    die("Error en la conexión a la base de datos: " . mysqli_connect_error());
}

// Definir ruta de backups
define('BACKUP_PATH', __DIR__ . '/backups/');

// Crear carpeta de backup si no existe
if (!file_exists(BACKUP_PATH) && !mkdir(BACKUP_PATH, 0777, true)) {
    die("Error al crear el directorio de backups.");
}

// Verificar permisos de escritura
if (!is_writable(BACKUP_PATH)) {
    die("No se tienen permisos de escritura en: " . BACKUP_PATH);
}

// Obtener fecha y hora
$fecha = date("d_m_Y");
$hora = date("H-i-s");
$archivoBackup = "Backup_SIAD_{$fecha}_({$hora}_hrs).sql";

// Obtener las tablas de la base de datos
$tables = [];
$result = mysqli_query($conexion, 'SHOW TABLES');

if (!$result) {
    die("Error al obtener las tablas: " . mysqli_error($conexion));
}

while ($row = mysqli_fetch_row($result)) {
    $tables[] = $row[0];
}
mysqli_free_result($result);

$sql = "SET FOREIGN_KEY_CHECKS=0;\n\n";
$sql .= "CREATE DATABASE IF NOT EXISTS `" . BD . "`;\n\n";
$sql .= "USE `" . BD . "`;\n\n";

foreach ($tables as $table) {
    // Obtener la estructura de la tabla
    $createTableQuery = mysqli_query($conexion, "SHOW CREATE TABLE `$table`");
    if (!$createTableQuery) {
        die("Error al obtener estructura de la tabla $table: " . mysqli_error($conexion));
    }

    $row2 = mysqli_fetch_row($createTableQuery);
    $sql .= "DROP TABLE IF EXISTS `$table`;\n";
    $sql .= $row2[1] . ";\n\n";
    mysqli_free_result($createTableQuery);

    // Obtener los datos de la tabla
    $result = mysqli_query($conexion, "SELECT * FROM `$table`");
    if (!$result) {
        die("Error al obtener datos de la tabla $table: " . mysqli_error($conexion));
    }

    $numFields = mysqli_num_fields($result);

    while ($row = mysqli_fetch_row($result)) {
        $values = [];
        for ($j = 0; $j < $numFields; $j++) {
            $values[] = isset($row[$j]) ? "'" . mysqli_real_escape_string($conexion, $row[$j]) . "'" : "NULL";
        }
        $sql .= "INSERT INTO `$table` VALUES(" . implode(",", $values) . ");\n";
    }
    mysqli_free_result($result);
    $sql .= "\n\n";
}

$sql .= "SET FOREIGN_KEY_CHECKS=1;";

// Guardar el archivo de respaldo
$archivo = BACKUP_PATH . $archivoBackup;
$handle = fopen($archivo, 'w');

if (!$handle) {
    die("Error al abrir el archivo de backup para escritura.");
}

if (fwrite($handle, $sql) === false) {
    die("Error al guardar el archivo de backup.");
}

fclose($handle);

// Descargar automáticamente el backup
if (file_exists($archivo)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($archivo) . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($archivo));
    readfile($archivo);
    exit;
} else {
    die("Error: No se encontró el archivo de backup.");
}
?>
