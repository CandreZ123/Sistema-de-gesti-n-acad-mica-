<?php
include('../conexion.php');

$id = $_POST['id'];

if (!$conexion->query("DELETE FROM directivos WHERE idDirectivo = '$id'")) {

  echo '<script> alert("Este registro no se puede borrar porque esta siendo utilizado por el sistema.");</script>';
}


$registro = $conexion->query("SELECT * FROM directivos ORDER BY idDirectivo ASC");


echo '<table class="table table-striped table-condensed table-hover table-responsive">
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
	while($registro2 = mysql_fetch_array($registro)){
		        echo '<tr>
		                     <td>'.$registro2['NombresDirectivo'].'</td>
                                <td>'.$registro2['ApellidosDirectivo'].'</td>
                                <td>'.$registro2['CedulaDirectivo'].'</td>
                                 <td>'.$registro2['CorreoDirectivo'].'</td>
                                <td>'.$registro2['CelularDirectivo'].'</td>
                                <td>'.$registro2['TelefonoDirectivo'].'</td>
                                <td>'.$registro2['DireccionDirectivo'].'</td>
                                <td>'.$registro2['Estado'].'</td>
                               <td> <a href="javascript:editarRegistro('.$registro2['idDirectivo'].');">
                              <img src="images/lapiz.png" width="25" height="25" alt="delete" title="Editar" /></a>
                              <a href="javascript:eliminarRegistro('.$registro2['idDirectivo'].');">
                              <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" /></a>
                        </td>
			         	</tr>';
	}
echo '</table>';
?>