<?php
// 1. Activar toda la información de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');

// 2. Verificar que el script se está ejecutando
file_put_contents(__DIR__ . '/debug.log', "Script iniciado\n", FILE_APPEND);

// 3. Incluir conexión y verificar
include_once __DIR__ . '/../../admin/conexion.php';
file_put_contents(__DIR__ . '/debug.log', "Conexión incluida\n", FILE_APPEND);

if (!$conexion) {
    die(json_encode(['error' => 'Error de conexión: ' . mysqli_connect_error()]));
}

// 4. Manejo de sesión robusto
session_start();
file_put_contents(__DIR__ . '/debug.log', "Sesión iniciada\n", FILE_APPEND);

if (!isset($_SESSION['NombreUsuario']) || $_SESSION['NivelUsuario'] != 2) {
    die(json_encode(['error' => 'Acceso no autorizado']));
}

// 5. Verificar método de solicitud
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['error' => 'Método no permitido']));
}

// 6. Registrar datos recibidos
file_put_contents(__DIR__ . '/debug.log', "Datos POST: " . print_r($_POST, true) . "\n", FILE_APPEND);
file_put_contents(__DIR__ . '/debug.log', "Datos FILES: " . print_r($_FILES, true) . "\n", FILE_APPEND);

// 7. Validación de datos esenciales
$required = ['idGrupo', 'descripcion', 'codigo'];
foreach ($required as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        die(json_encode(['error' => "Campo requerido faltante o vacío: $field"]));
    }
}

// 8. Verificar si se envió el formulario
if (!isset($_POST['subir'])) {
    die(json_encode(['error' => 'El formulario no fue enviado correctamente']));
}

// 9. Procesamiento seguro de datos
try {
    $idGrupo = filter_input(INPUT_POST, 'idGrupo', FILTER_VALIDATE_INT);
    $descripcion = trim($_POST['descripcion']);
    $codigoMaterial = trim($_POST['codigo']);
    $idDocente = $_SESSION['Codigo'];

    // Validar que el grupo es un número válido
    if ($idGrupo === false || $idGrupo <= 0) {
        throw new Exception("ID de grupo no válido");
    }

    // 10. Validar grupo asignado al docente
    $stmt = $conexion->prepare("SELECT 1 FROM asignaciones WHERE idGrupo = ? AND idDocente = ?");
    if (!$stmt) {
        throw new Exception("Error al preparar la consulta: " . $conexion->error);
    }
    
    $stmt->bind_param("ii", $idGrupo, $idDocente);
    if (!$stmt->execute()) {
        throw new Exception("Error al ejecutar la consulta: " . $stmt->error);
    }
    
    $result = $stmt->get_result();
    if (!$result->num_rows) {
        throw new Exception("No tienes permiso para este grupo o el grupo no existe");
    }

    // 11. Validar archivo
    if (!isset($_FILES['archivo']) || !isset($_FILES['archivo']['error'])) {
        throw new Exception("No se recibió ningún archivo");
    }

    if ($_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Error en la subida del archivo: " . $this->getUploadError($_FILES['archivo']['error']));
    }

    // 12. Configuración de archivo
    if (!class_exists('finfo')) {
        throw new Exception("Extensión fileinfo no está habilitada");
    }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $fileInfo->file($_FILES['archivo']['tmp_name']);
    
    $allowedMimes = [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];

    if (!in_array($mime, $allowedMimes)) {
        throw new Exception("Tipo de archivo no permitido. Solo se aceptan PDF y Word");
    }

    // 13. Directorio destino
   $uploadDir = 'C:/xampp/htdocs/Proyecto SIAD/docentes/material_didactico/pdf/archivos/';

    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            throw new Exception("No se pudo crear el directorio de destino");
        }
    }

    // 14. Nombre único seguro
    $extension = array_search($mime, $allowedMimes);
    $originalName = pathinfo($_FILES['archivo']['name'], PATHINFO_FILENAME);
    $safeFilename = preg_replace('/[^A-Za-z0-9_-]/', '', $originalName);
    $safeName = sprintf('%s_%s.%s', $safeFilename, uniqid(), $extension);
    $destination = $uploadDir . $safeName;

    // 15. Mover archivo
    if (!move_uploaded_file($_FILES['archivo']['tmp_name'], $destination)) {
        throw new Exception("No se pudo guardar el archivo en el servidor");
    }

    // 16. Insertar en BD
   $insertStmt = $conexion->prepare("
    INSERT INTO material_didactico 
    (Descripcion, Archivo, CodigoMaterial, Fecha_subida, idNumeroAsignacion, idDocente) 
    VALUES (?, ?, ?, NOW(), ?, ?)
");

// Y cambia el bind_param para que coincida
$insertStmt->bind_param("sssii", $descripcion, $safeName, $codigoMaterial, $idNumeroAsignacion, $idDocente);
    
    if (!$insertStmt) {
        throw new Exception("Error al preparar la inserción: " . $conexion->error);
    }
    
    $insertStmt->bind_param("sssii", $descripcion, $safeName, $codigoMaterial, $idGrupo, $idDocente);
    
    if (!$insertStmt->execute()) {
        throw new Exception("Error al guardar en BD: " . $insertStmt->error);
    }

    
   // 17. Redirección exitosa
echo "<script>
    alert('Material enviado correctamente');
    window.location.href = 'http://localhost/Proyecto%20SIAD/docentes/material_didactico.php';
</script>";
exit();



   

} catch (Exception $e) {
    // 18. Manejo de errores
    file_put_contents(__DIR__ . '/debug.log', "Error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
    ]);
} finally {
    // 19. Limpieza
    if (isset($stmt)) $stmt->close();
    if (isset($insertStmt)) $insertStmt->close();
    $conexion->close();
}

// Función para traducir códigos de error de subida
function getUploadError($errorCode) {
    $errors = [
        UPLOAD_ERR_INI_SIZE => 'El archivo excede el tamaño permitido por el servidor',
        UPLOAD_ERR_FORM_SIZE => 'El archivo excede el tamaño permitido por el formulario',
        UPLOAD_ERR_PARTIAL => 'El archivo solo se subió parcialmente',
        UPLOAD_ERR_NO_FILE => 'No se seleccionó ningún archivo',
        UPLOAD_ERR_NO_TMP_DIR => 'Falta el directorio temporal',
        UPLOAD_ERR_CANT_WRITE => 'No se pudo escribir el archivo en el disco',
        UPLOAD_ERR_EXTENSION => 'Una extensión de PHP detuvo la subida del archivo'
    ];
    return $errors[$errorCode] ?? 'Error desconocido al subir el archivo';
}
?>