<?php
include('../conexion.php');

$id = $_POST['id-registro'];
$proceso = $_POST['pro'];
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$cedula = $_POST['cedula'];
$correo = $_POST['correo'];
$celular = $_POST['celular'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];
$estado = $_POST['estado'];
$foto = "images/fotos_perfil/perfil.jpg";

switch($proceso){
    case 'Registro': 
        // Insertar directivo
        mysqli_query($conexion, "INSERT INTO directivos (NombresDirectivo, ApellidosDirectivo, CedulaDirectivo, CorreoDirectivo, CelularDirectivo, TelefonoDirectivo, DireccionDirectivo, Estado, Foto) 
                               VALUES ('$nombre', '$apellido', '$cedula', '$correo', '$celular', '$telefono', '$direccion', '$estado', '$foto')");
        
        // Obtener ID del directivo recién insertado
        $consulta = mysqli_query($conexion, "SELECT idDirectivo from directivos where CedulaDirectivo = '$cedula' and CorreoDirectivo = '$correo'");              
        while($filas = mysqli_fetch_array($consulta)){
            $codigo_directivo = $filas['idDirectivo'];                           
        }
        
        // Insertar usuario para el directivo (nivel 4)
        mysqli_query($conexion, "INSERT INTO usuarios (NombreUsuario, PassUsuario, NivelUsuario, Codigo) 
                               VALUES('$correo','$cedula','4','$codigo_directivo')");
        break;
        
    case 'Edicion': 
        mysqli_query($conexion, "UPDATE directivos SET NombresDirectivo = '$nombre', ApellidosDirectivo = '$apellido', CedulaDirectivo = '$cedula', 
                               CorreoDirectivo = '$correo', CelularDirectivo = '$celular', TelefonoDirectivo = '$telefono', 
                               DireccionDirectivo = '$direccion', Estado = '$estado' where idDirectivo = '$id'");

        mysqli_query($conexion, "UPDATE usuarios SET NombreUsuario = '$correo', PassUsuario = '$cedula' where Codigo = '$id'");
        break;
}

$registro = mysqli_query($conexion, "SELECT * FROM directivos ORDER BY idDirectivo ASC");

echo '<table class="table table-striped table-condensed table-hover">
        <tr>
            <th width="10%">Nombres</th>
            <th width="10%">Apellidos</th>
            <th width="15%">Cedula</th>
            <th width="10%">Correo</th>
            <th width="10%">Celular</th>
            <th width="10%">Telefono</th>
            <th width="20%">Direccion</th>
            <th width="5%">Estado</th>            
            <th width="10%">Opciones</th>
        </tr>';

while($registro2 = mysqli_fetch_array($registro)){
    echo '<tr>
            <td>'.$registro2['NombresDirectivo'].'</td>
            <td>'.$registro2['ApellidosDirectivo'].'</td>
            <td>'.$registro2['CedulaDirectivo'].'</td>
            <td>'.$registro2['CorreoDirectivo'].'</td>
            <td>'.$registro2['CelularDirectivo'].'</td>
            <td>'.$registro2['TelefonoDirectivo'].'</td>
            <td>'.$registro2['DireccionDirectivo'].'</td>
            <td>'.$registro2['Estado'].'</td>
            <td>
                <a href="javascript:editarRegistro('.$registro2['idDirectivo'].');">
                    <img src="images/lapiz.png" width="25" height="25" alt="delete" title="Editar" />
                </a>
                <a href="javascript:eliminarRegistro('.$registro2['idDirectivo'].');">
                    <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" />
                </a>
            </td>
        </tr>';
}

echo '</table>';
?>