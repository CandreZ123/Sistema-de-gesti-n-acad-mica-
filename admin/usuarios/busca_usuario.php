<?php
include('../conexion.php');
$dato = $_POST['dato'];

$consulta = $conexion->query("SELECT * FROM usuarios WHERE NombreUsuario LIKE '%$dato%' ORDER BY idUsuario ASC");

echo '<table class="table table-striped table-condensed table-hover table-responsive">
        <tr>
            <th width="20%">Nombre Usuario</th>
            <th width="20%">Contraseña</th>
            <th width="20%">Nivel usuario</th>
            <th width="20%">Codigo</th>            
            <th width="20%">Opciones</th>
        </tr>';

if ($consulta->num_rows > 0) {
    while ($registro2 = $consulta->fetch_array()) {
        echo '<tr>
                <td>'.$registro2['NombreUsuario'].'</td>
                <td>
                    <span class="password" data-pass="'.$registro2['PassUsuario'].'">********</span>
                    <a href="javascript:void(0);" onclick="togglePassword(this)">
                        <i class="fa fa-eye" title="Ver contraseña"></i>
                    </a>
                </td>
                <td>'.$registro2['NivelUsuario'].'</td>
                <td>'.$registro2['Codigo'].'</td>
               <td> 
                      <a href="javascript:editarRegistro('.$registro2['idUsuario'].');">
                      <img src="images/lapiz.png" width="25" height="25" alt="delete" title="Editar" /></a>
                      <a href="javascript:eliminarRegistro('.$registro2['idUsuario'].');">
                      <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" /></a>
               </td>

            </tr>';
    }
} else {
    echo '<tr>
            <td colspan="5">No se encontraron resultados</td>
          </tr>';
}
echo '</table>';
?>

<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Script para mostrar/ocultar contraseña -->
<script>
function togglePassword(element) {
    const span = element.parentNode.querySelector('.password');
    const icon = element.querySelector('i');

    if (span.innerText === '********') {
        // Mostrar contraseña
        span.innerText = span.getAttribute('data-pass');
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
        icon.title = "Ocultar contraseña";
    } else {
        // Ocultar contraseña
        span.innerText = '********';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
        icon.title = "Ver contraseña";
    }
}
</script>
