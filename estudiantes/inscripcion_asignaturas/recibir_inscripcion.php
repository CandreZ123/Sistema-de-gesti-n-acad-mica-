<?php
session_start();

include ('../../admin/conexion.php');

// Habilitar reportes de error para detectar problemas en MySQL
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Verificar si los datos han sido enviados
$idCarrera = $_POST['carrera'] ?? null;
$idAsignatura = $_POST['asignatura'] ?? null;
$idEstudiante = $_POST['estudiante'] ?? null;
$observaciones = $_POST['observaciones'] ?? null;

// Validar que los campos obligatorios no estén vacíos
if (!$idCarrera || !$idAsignatura || !$idEstudiante) {
    die("Error: Todos los campos obligatorios deben estar completos.");
}

// Evitar inyecciones SQL
$idCarrera = mysqli_real_escape_string($conexion, $idCarrera);
$idAsignatura = mysqli_real_escape_string($conexion, $idAsignatura);
$idEstudiante = mysqli_real_escape_string($conexion, $idEstudiante);
$observaciones = mysqli_real_escape_string($conexion, $observaciones);

// Insertar datos en la base de datos
$query = "INSERT INTO inscripciones_asignaturas (idEstudiante, idAsignatura, idCarrera, observaciones) 
          VALUES ('$idEstudiante', '$idAsignatura', '$idCarrera', '$observaciones')";

$resultado = mysqli_query($conexion, $query);

if ($resultado) {
    echo "Inscripción realizada con éxito.";
} else {
    echo "Error al registrar: " . mysqli_error($conexion);
}
?>


