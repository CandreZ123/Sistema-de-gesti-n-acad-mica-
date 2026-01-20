<?php
session_start();
include 'conexion.php';

if(isset($_POST['carrera']) && isset($_POST['grupo'])) {
    $idCarrera = $_POST['carrera'];
    $idGrupo = $_POST['grupo'];
    $observaciones = $_POST['observaciones'];
    
    // Verificar si es para todas las asignaturas
    $todas_asignaturas = isset($_POST['todas_asignaturas']) ? true : false;
    
    // Verificar si es para todos los estudiantes
    $todos_estudiantes = isset($_POST['todos_estudiantes']) ? true : false;
    
    if($todas_asignaturas) {
        // Obtener todas las asignaturas del grupo
        $query_asignaturas = "SELECT idAsignatura FROM asignaturas WHERE idGrupo = $idGrupo";
        $result_asignaturas = mysqli_query($conexion, $query_asignaturas);
        $asignaturas = array();
        while($row = mysqli_fetch_assoc($result_asignaturas)) {
            $asignaturas[] = $row['idAsignatura'];
        }
    } else {
        $asignaturas = array($_POST['asignaturas']);
    }
    
    if($todos_estudiantes) {
        // Obtener todos los estudiantes del grupo
        $query_estudiantes = "SELECT idEstudiante FROM estudiantes WHERE idGrupo = $idGrupo";
        $result_estudiantes = mysqli_query($conexion, $query_estudiantes);
        $estudiantes = array();
        while($row = mysqli_fetch_assoc($result_estudiantes)) {
            $estudiantes[] = $row['idEstudiante'];
        }
    } else {
        $estudiantes = array($_POST['estudiante']);
    }
    
    // Insertar todas las combinaciones
    foreach($asignaturas as $asignatura) {
        foreach($estudiantes as $estudiante) {
            // Verificar si ya existe la inscripción
            $query_check = "SELECT idInscripcion FROM inscripciones_asignaturas 
                           WHERE idEstudiante = $estudiante AND idAsignatura = $asignatura";
            $result_check = mysqli_query($conexion, $query_check);
            
            if(mysqli_num_rows($result_check) == 0) {
                // Insertar nueva inscripción
                $query = "INSERT INTO inscripciones_asignaturas 
                         (idCarrera, idGrupo, idAsignatura, idEstudiante, fechaInscripcion, observaciones) 
                         VALUES ($idCarrera, $idGrupo, $asignatura, $estudiante, NOW(), '$observaciones')";
                mysqli_query($conexion, $query);
            }
        }
    }
    
    echo "<script>alert('Inscripciones realizadas con éxito'); window.location='inscripcion_Asignaturas.php';</script>";
} else {
    echo "<script>alert('Error en los datos recibidos'); window.location='inscripciones_asignaturas.php';</script>";
}
?>