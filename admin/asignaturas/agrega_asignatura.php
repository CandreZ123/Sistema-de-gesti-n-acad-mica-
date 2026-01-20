<?php
include('../conexion.php'); // Asegúrate de que este archivo usa `mysqli_*`

$id = $_POST['id-registro'] ?? null;
$proceso = $_POST['pro'] ?? '';
$nombre = $_POST['nombre'] ?? '';
$carrera = $_POST['carrera'] ?? '';
$year = $_POST['year'] ?? '';
$cuatrimestre = $_POST['cuatrimestre'] ?? '';

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

switch ($proceso) {
    case 'Registro':
        $stmt = $conexion->prepare("INSERT INTO asignaturas (NombreAsignatura, IdCarrera, IdGrupo, IdCuatrimestre) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("siii", $nombre, $carrera, $year, $cuatrimestre);
          if(!$stmt->execute()){
            die("Error al registrar: " . $stmt->error);
        }
        $stmt->close();
        break;

    case 'Edicion':
        $stmt = $conexion->prepare("UPDATE asignaturas SET NombreAsignatura = ?, IdCarrera = ?, IdGrupo = ?, IdCuatrimestre = ? WHERE idAsignatura = ?");
        $stmt->bind_param("siiii", $nombre, $carrera, $year, $cuatrimestre, $id);
        $stmt->execute();
        $stmt->close();
        break;
}

// Consulta para obtener los datos actualizados
$resultado = mysqli_query($conexion, "SELECT * FROM asignaturas ORDER BY idAsignatura DESC")
    or die("Error en la consulta: " . mysqli_error($conexion));

    //Muestra los datos en una tabla
   // echo "<table class='table table-striped table-condensed table-hover'>";
   // echo "<tr>
         //   <th>ID</th>
        //   <th>Nombre Asignatura</th>
         //   <th>IdCarrera</th>
         //   <th>IdGrupo</th>
         //   <th>IdCuatrimestre</th>
        //  </tr>";
         
        //  while($fila = mysqli_fetch_assoc($resultado)) {
        //    echo "<tr>";
        //    echo "<td>" . $fila['idAsignatura'] . "</td>";
         //   echo "<td>" . $fila['NombreAsignatura'] . "</td>";
         //   echo "<td>" . $fila['IdCarrera'] . "</td>";
          //  echo "<td>" . $fila['IdGrupo'] . "</td>";
        //   echo "<td>" . $fila['IdCuatrimestre'] . "</td>";

    //      }
  //  echo "</table>";
    

// Obtener datos actualizados
$query = "SELECT asignaturas.idAsignatura AS id, 
                 asignaturas.NombreAsignatura AS Asignatura, 
                 carreras.NombreCarrera AS Carrera, 
                 grupos.NombreGrupo AS Grupo, 
                 cuatrimestres.NombreCuatrimestre AS Cuatrimestre 
          FROM asignaturas 
          INNER JOIN carreras ON asignaturas.IdCarrera = carreras.idCarrera 
          INNER JOIN cuatrimestres ON asignaturas.IdCuatrimestre = cuatrimestres.idCuatrimestre 
          INNER JOIN grupos ON asignaturas.IdGrupo = grupos.idGrupo 
          ORDER BY asignaturas.idAsignatura ASC";


$registro = $conexion->query($query);

if (!$registro) {
    die("Error en la consulta: " . $conexion->error);
}

echo '<table class="table table-striped table-condensed table-hover">
        <tr>
            <th width="20%">Asignatura</th>  
            <th width="20%">Grado</th> 
            <th width="20%">Grupo</th>
            <th width="20%">Nivel</th>       
            <th width="20%">Acciones</th>
            
        </tr>';

while ($registro2 = $registro->fetch_assoc()) {
    echo '<tr>
            <td>' . htmlspecialchars($registro2['Asignatura']) . '</td>
            <td>' . htmlspecialchars($registro2['Carrera']) . '</td>
            <td>' . htmlspecialchars($registro2['Grupo']) . '</td> 
            <td>' . htmlspecialchars($registro2['Cuatrimestre']) . '</td>
            <td>
                <a href="javascript:editarRegistro(' . $registro2['id'] . ');">
                    <img src="images/lapiz.png" width="25" height="25" alt="Editar" title="Editar" />
                </a>
                <a href="javascript:eliminarRegistro(' . $registro2['id'] . ');">
                    <img src="images/borrar.png" width="25" height="25" alt="Eliminar" title="Eliminar" />
                </a>
            </td>
        </tr>';
}

echo '</table>';

$conexion->close();
?>
