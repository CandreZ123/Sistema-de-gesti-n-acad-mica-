<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'Connet.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['status' => 'error', 'message' => 'Método no permitido']));
}

if (!isset($_POST['restorePoint']) || empty($_POST['restorePoint'])) {
    die(json_encode(['status' => 'error', 'message' => 'No se especificó punto de restauración']));
}

try {
    // Limpieza y validación del nombre de archivo
    $restoreFileName = SGBD::limpiarCadena($_POST['restorePoint']);
    $restoreFileName = basename($restoreFileName);
    
    if (!str_ends_with($restoreFileName, '.sql')) {
        $restoreFileName .= '.sql';
    }

    // Construcción de ruta segura
    $backupBaseDir = __DIR__ . '/backup_SIAD';
    $backupBaseDir = str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $backupBaseDir);
    $backupBaseDir = rtrim($backupBaseDir, DIRECTORY_SEPARATOR);
    
    $rutaArchivo = $backupBaseDir . DIRECTORY_SEPARATOR . $restoreFileName;

    // Verificación de archivo
    if (!file_exists($rutaArchivo)) {
        throw new Exception("El archivo de restauración no existe");
    }

    // Procesamiento del archivo SQL
    $contenidoSQL = file_get_contents($rutaArchivo);
    if ($contenidoSQL === false) {
        throw new Exception("Error al leer el archivo de backup");
    }

    // Ejecución de consultas
    $queries = array_filter(array_map('trim', explode(';', $contenidoSQL)));
    $results = ['success' => 0, 'errors' => 0];

    foreach ($queries as $query) {
        if (!empty($query)) {
            SGBD::sql($query . ';') ? $results['success']++ : $results['errors']++;
        }
    }

    // Respuesta JSON exitosa
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'success',
        'message' => "Restauración completada. Consultas ejecutadas: {$results['success']}",
        'file' => $restoreFileName,
        'errors' => $results['errors']
    ]);

} catch (Exception $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
        'file' => $restoreFileName ?? 'N/A'
    ]);
}
?>