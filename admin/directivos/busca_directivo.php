<?php
include('../conexion.php');

$dato = isset($_POST['dato']) ? $conexion->real_escape_string($_POST['dato']) : '';
$registro = $conexion->query("SELECT * FROM directivos WHERE NombresDirectivo LIKE '%$dato%' ORDER BY idDirectivo ASC");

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
           if ($registro->num_rows > 0) {

            while ($registro2 = $registro->fetch_array()) {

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
      }else{
      	echo '<tr>
      				<td colspan="10">No se encontraron resultados</td>
      			</tr>';
      }
      echo '</table>';
?>
