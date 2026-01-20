<?php
include('../conexion.php');

// Obtén el dato enviado por POST
$dato = $_POST['dato'] ?? '';
$dato = mysqli_real_escape_string($conexion, $dato); // Prevención de SQL injection

// Construye la consulta con búsqueda case-insensitive y que incluya el grupo
$query = "SELECT 
            inscripciones_asignaturas.idInscripcion AS Codigo, 
            carreras.NombreCarrera AS Carrera, 
            grupos.NombreGrupo AS Grupo,
            asignaturas.NombreAsignatura AS Asignatura, 
            CONCAT(estudiantes.NombresEstudiante, ' ', estudiantes.ApellidosEstudiante) AS Estudiantes,
            inscripciones_asignaturas.fechaInscripcion AS fecha, 
            inscripciones_asignaturas.observaciones AS observaciones 
          FROM inscripciones_asignaturas 
          INNER JOIN carreras ON inscripciones_asignaturas.idCarrera = carreras.idCarrera 
          INNER JOIN grupos ON inscripciones_asignaturas.idGrupo = grupos.idGrupo
          INNER JOIN asignaturas ON inscripciones_asignaturas.idAsignatura = asignaturas.idasignatura 
          INNER JOIN estudiantes ON inscripciones_asignaturas.idEstudiante = estudiantes.idestudiante
          WHERE LOWER(CONCAT(estudiantes.NombresEstudiante, ' ', estudiantes.ApellidosEstudiante)) LIKE LOWER('%$dato%')
          ORDER BY inscripciones_asignaturas.fechaInscripcion DESC";

// Ejecuta la consulta
$registro = mysqli_query($conexion, $query) or die("Error en la consulta: " . mysqli_error($conexion));

// Construye la tabla de resultados
echo '<div class="table-responsive">
        <table class="table table-striped table-condensed table-hover">
            <thead>
                <tr>
                    <th>Grado</th>
                    <th>Grupo</th>
                    <th>Asignatura</th>
                    <th>Estudiante</th>
                    <th>Fecha</th>
                    <th>Observaciones</th>
                </tr>
            </thead>
            <tbody>';

if(mysqli_num_rows($registro) > 0){
    while($registro2 = mysqli_fetch_assoc($registro)){
        echo '<tr>
                <td>' . htmlspecialchars($registro2['Carrera']) . '</td>
                <td>' . htmlspecialchars($registro2['Grupo']) . '</td>
                <td>' . htmlspecialchars($registro2['Asignatura']) . '</td>
                <td>' . htmlspecialchars($registro2['Estudiantes']) . '</td>
                <td>' . htmlspecialchars($registro2['fecha']) . '</td>
                <td>' . htmlspecialchars($registro2['observaciones']) . '</td>
              </tr>';
    }
} else {
    echo '<tr>
            <td colspan="6" class="text-center">No se encontraron resultados</td>
          </tr>';
}

echo '</tbody>
      </table>
    </div>';
?>