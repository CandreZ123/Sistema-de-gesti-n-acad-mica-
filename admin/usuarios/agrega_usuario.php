<?php
include('../conexion.php');

$id = $_POST['id-registro'];
$proceso = $_POST['pro'];
$nombre = $_POST['nombre'];
$pass = $_POST['pass'];
$nivel = $_POST['nivel'];
$codigo = $_POST['codigo'];    

switch($proceso){   
  case 'Registro':
    // 🔒 Encriptar la contraseña antes de guardarla
    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (NombreUsuario, PassUsuario, NivelUsuario, Codigo, Foto) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $foto = "images/fotos_perfil/perfil.jpg"; 
    $stmt->bind_param("ssiss", $nombre, $hash, $nivel, $codigo, $foto);
    $stmt->execute();
    $stmt->close();  
    break;   

  case 'Edicion': 
    if (!empty($pass)) {
        // Si el admin/usuario cambia la contraseña, la encriptamos
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET NombreUsuario=?, PassUsuario=?, NivelUsuario=?, Codigo=? WHERE idUsuario=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssisi", $nombre, $hash, $nivel, $codigo, $id);
    } else {
        // Si no se cambia la contraseña, dejamos la que ya existe
        $sql = "UPDATE usuarios SET NombreUsuario=?, NivelUsuario=?, Codigo=? WHERE idUsuario=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sisi", $nombre, $nivel, $codigo, $id);
    }
    $stmt->execute();
    $stmt->close();
    break;

}

$registro = $conexion->query("SELECT * FROM usuarios ORDER BY idUsuario ASC");

echo '<table class="table table-striped table-condensed table-hover">
        <tr>
            <th width="20%">Nombre Usuario</th>
            <th width="20%">Contraseña</th>
            <th width="20%">Nivel usuario</th>
            <th width="20%">Codigo</th>            
            <th width="20%">Opciones</th>   
        </tr>';
while ($registro2 = $registro->fetch_array()) {  
    
    echo '<tr>
              <td>'.$registro2['NombreUsuario'].'</td>
          <!--<td>'.$registro2['PassUsuario'].'</td>-->
              <td>********</td> 
              <td>'.$registro2['NivelUsuario'].'</td>
              <td>'.$registro2['Codigo'].'</td>
              <td> 
                  <a href="javascript:editarRegistro('.$registro2['idUsuario'].');">
                      <img src="images/lapiz.png" width="25" height="25" alt="delete" title="Editar" />
                  </a>
                  <a href="javascript:eliminarRegistro('.$registro2['idUsuario'].');">
                      <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" />
                  </a>
              </td>
          </tr>';
}
echo '</table>';    
?>
