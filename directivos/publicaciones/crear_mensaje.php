<?php
include($_SERVER['DOCUMENT_ROOT'] . '/Proyecto SIAD/admin/conexion.php');
session_start();

// 1. Validar sesión y permisos
if (!isset($_SESSION['Codigo']) || !isset($_SESSION['NivelUsuario']) || $_SESSION['NivelUsuario'] != 4) {
    $_SESSION['mensaje_error'] = '❌ Acceso no autorizado';
    header("Location: crear_mensaje.php");
    exit;
}

// 2. Obtener ID de usuario verificando el Código de sesión
$consulta_usuario = "SELECT idUsuario FROM usuarios WHERE Codigo = ? LIMIT 1";
$stmt_usuario = mysqli_prepare($conexion, $consulta_usuario);
mysqli_stmt_bind_param($stmt_usuario, "s", $_SESSION['Codigo']);
mysqli_stmt_execute($stmt_usuario);
$resultado_usuario = mysqli_stmt_get_result($stmt_usuario);

if (mysqli_num_rows($resultado_usuario) == 0) {
    $_SESSION['mensaje_error'] = '❌ Usuario no encontrado en la base de datos';
    header("Location: crear_mensaje.php");
    exit;
}

$usuario = mysqli_fetch_assoc($resultado_usuario);
$usuario_id = $usuario['idUsuario'];

// 3. Procesar datos del formulario
$titulo = trim($_POST['titulo'] ?? '');
$contenido = trim($_POST['contenido'] ?? '');
$tipo = $_POST['tipo'] ?? 'general';
$archivo_nombre = $_FILES['archivo']['name'] ?? '';

// Validación de campos
if (empty($titulo) || empty($contenido)) {
    $_SESSION['mensaje_error'] = '❌ El título y contenido son obligatorios';
    header("Location: crear_mensaje.php");
    exit;
}

// 4. Manejo de archivos
$ruta_archivo = null;
if (!empty($_FILES['archivo']['tmp_name'])) {
    $directorio = $_SERVER['DOCUMENT_ROOT'] . '/Proyecto SIAD/admin/mensajes/uploads/';
    if (!is_dir($directorio)) {
        mkdir($directorio, 0777, true); // Crea la carpeta si no existe
    }

    // Generar nombre único
    $extension = pathinfo($archivo_nombre, PATHINFO_EXTENSION);
    $nombre_archivo = uniqid('pub_', true) . '.' . $extension;
    $ruta_archivo = $nombre_archivo;

    if (!move_uploaded_file($_FILES['archivo']['tmp_name'], $directorio . $nombre_archivo)) {
        $_SESSION['mensaje_error'] = '❌ Error al subir el archivo adjunto';
        header("Location: crear_mensaje.php");
        exit;
    }
}

// 5. Insertar publicación en la base de datos
$sql = "INSERT INTO publicaciones (titulo, contenido, tipo, archivo, usuario_id, fecha) VALUES (?, ?, ?, ?, ?, NOW())";
$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "ssssi", $titulo, $contenido, $tipo, $ruta_archivo, $usuario_id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['mensaje_exito'] = '✅ Publicación creada exitosamente';
} else {
    $_SESSION['mensaje_error'] = '❌ Error al guardar: ' . mysqli_error($conexion);
}

// 6. Liberar recursos y redirigir
mysqli_stmt_close($stmt);
mysqli_close($conexion);

header("Location: /Proyecto SIAD/directivos/publicaciones.php");
exit;
