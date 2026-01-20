<?php
session_start();
include '../admin/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['grupos'])) {
        echo "<script>alert('Debe seleccionar al menos un grupo.'); window.location='directivos.php';</script>";
        exit();
    }

    $fecha = date('Y-m-d');
    $grupos = $_POST['grupos'];

    foreach ($grupos as $idGrupo) {
        $queryEstudiantes = "SELECT idEstudiante FROM estudiantes WHERE idGrupo = $idGrupo";
        $resEstudiantes = mysqli_query($conexion, $queryEstudiantes);

        while ($row = mysqli_fetch_assoc($resEstudiantes)) {
            $idEstudiante = $row['idEstudiante'];

            // Evitar duplicados (si ya tiene encuesta pendiente sin responder)
            $check = mysqli_query($conexion, "SELECT * FROM encuesta_pendiente WHERE estudiante_id = $idEstudiante AND respondido = 0");
            if (mysqli_num_rows($check) === 0) {
                mysqli_query($conexion, "INSERT INTO encuesta_pendiente (estudiante_id, fecha_envio, respondido)
                                         VALUES ($idEstudiante, '$fecha', 0)");
            }
        }
    }

    echo "<script>alert('Encuesta enviada exitosamente a los estudiantes de los grupos seleccionados.'); 
          window.location='directivos.php';</script>";
    exit();
}
?>
