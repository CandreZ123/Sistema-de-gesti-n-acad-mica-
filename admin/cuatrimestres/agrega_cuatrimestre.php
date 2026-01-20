
<?php
include('../conexion.php');

$id = $_POST['id-registro'];
$proceso = $_POST['pro'];
$nombre = $_POST['nombre'];

switch($proceso) {

   case 'Registro':
      // Inserta el nuevo cuatrimestre
      $stmt = $conexion->prepare("INSERT INTO cuatrimestres (NombreCuatrimestre) VALUES (?)");
      $stmt->bind_param("s", $nombre);
      if(!$stmt->execute()){
          die("Error al registrar: " . $stmt->error);
      }
      $stmt->close();
      break;

      case 'Consulta':
         $consulta = $conexion->query("SELECT Foto FROM usuarios WHERE Codigo = $codigo");
         break;
   case 'Edicion':
       mysqli_query($conexion, "UPDATE cuatrimestres SET NombreCuatrimestre = '$nombre' WHERE idCuatrimestre = '$id'");
       break;
   default:
      
       break;
}

$registro = mysqli_query($conexion, "SELECT * FROM cuatrimestres ORDER BY idCuatrimestre ASC");

echo '<table class="table table-striped table-condensed table-hover">
        <tr>
          <th width="80%">Nombre del Nivel</th>           
          <th width="20%">Opciones</th>
        </tr>';

	while($registro2 = mysqli_fetch_array($registro)){
		echo '<tr>
                      <td>'.$registro2['NombreCuatrimestre'].'</td>
                       <td> <a href="javascript:editarRegistro('.$registro2['idCuatrimestre'].');">
                          <img src="images/lapiz.png" width="25" height="25" alt="delete" title="Editar" /></a>
                          <a href="javascript:eliminarRegistro('.$registro2['idCuatrimestre'].');">
                          <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" /></a>
                          </td>
                </tr>';
  }
	
   echo '</table>';
?>