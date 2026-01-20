<?php
include('../conexion.php');

// Validar que 'id' fue enviado correctamente
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    echo '<script> alert("ID inválido.");</script>';
    exit;
}

$id = intval($_POST['id']); // Convertir a entero para seguridad

// Intentar eliminar el registro
$query = "DELETE FROM inscripciones_asignaturas WHERE idInscripcion = $id";
if (!mysqli_query($conexion, $query)) {
    echo '<script> alert("Este registro no se puede borrar porque está siendo utilizado por el sistema.");</script>';
}

// Obtener los registros actualizados con los mismos JOIN que en la tabla principal
$registro = mysqli_query($conexion, "
SELECT 
    ia.idInscripcion as Codigo,
    c.NombreCarrera as Carrera,
    a.NombreAsignatura as Asignatura,
    CONCAT(e.NombresEstudiante, ' ', e.ApellidosEstudiante) as Estudiantes,
    ia.fechaInscripcion as fecha,
    ia.observaciones as observaciones
FROM inscripciones_asignaturas ia
INNER JOIN carreras c ON ia.idCarrera = c.idCarrera
INNER JOIN asignaturas a ON ia.idAsignatura = a.idasignatura
INNER JOIN estudiantes e ON ia.idEstudiante = e.idestudiante
ORDER BY ia.idInscripcion ASC
");

// Mostrar la tabla
echo '<table class="table table-striped table-condensed table-hover table-responsive">
        <tr>
           
            <th width="15%">Grado</th>
            <th width="20%">Asignatura</th>
            <th width="10%">Estudiante</th>
            <th width="10%">Fecha</th>
            <th width="30%">Observaciones</th>
            <th width="10%">Acciones</th>
        </tr>';

if (mysqli_num_rows($registro) > 0) {
    while ($registro2 = mysqli_fetch_assoc($registro)) {
        echo '<tr>
                
                <td>' . $registro2['Carrera'] . '</td>
                <td>' . $registro2['Asignatura'] . '</td>
                <td>' . $registro2['Estudiantes'] . '</td>
                <td>' . $registro2['fecha'] . '</td>
                <td>' . $registro2['observaciones'] . '</td>
                <td>
                    <a href="javascript:editarRegistro(' . $registro2['Codigo'] . ');">
                        <img src="images/lapiz.png" width="25" height="25" alt="Editar" title="Editar" />
                    </a>
                    <a href="javascript:eliminarRegistro(' . $registro2['Codigo'] . ');">
                        <img src="images/borrar.png" width="25" height="25" alt="Eliminar" title="Eliminar" />
                    </a>
                </td>
            </tr>';
    }
} else {
    echo '<tr><td colspan="7">No se encontraron resultados</td></tr>';
}
echo '</table>';
?>
