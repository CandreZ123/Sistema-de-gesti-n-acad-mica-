<?php
require('../../admin/conexion.php');

if (isset($_POST['dato'])) {  
    $busqueda = mysqli_real_escape_string($conexion, $_POST['dato']);

    $sql = "SELECT idNumeroAsignacion, Descripcion, Archivo, CodigoMaterial, Fecha_Subida 
            FROM material_didactico 
            WHERE Descripcion LIKE '%$busqueda%' 
            OR CodigoMaterial LIKE '%$busqueda%'";

    $resultado = mysqli_query($conexion, $sql);

    if ($resultado) {
        if (mysqli_num_rows($resultado) > 0) {
            echo "<table class='table table-striped table-hover' id='tabla-materiales'>"; // Aseguramos que tiene id
            echo "<tr>
                    <th>Descripción</th>
                    <th>Archivo</th>
                    <th>Fecha</th>
                    <th>Opciones</th>
                  </tr>";

            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['Descripcion']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['Archivo']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['Fecha_Subida']) . "</td>";
                echo '<td> 
                        <a href="material_didactico/pdf/archivo.php?id=' . $fila['CodigoMaterial'] . '" target="_blank" title="Ver Archivo">
                            <img src="/Proyecto SIAD/docentes/images/verArchivo.png" width="25px" height="25px">
                        </a>
                        <a href="material_didactico/editar_material.php?id=' . $fila['CodigoMaterial'] . '" title="Editar">
                            <img src="/Proyecto SIAD/docentes/images/lapiz.png" width="25px" height="25px">
                        </a>
                        <a href="javascript:void(0);" onclick="eliminarRegistro(' . $fila['CodigoMaterial'] . ')">
                            <img src="images/borrar.png" width="25" height="25" alt="delete" title="Eliminar" />
                        </a>


                      </td>';
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No se encontraron resultados.</p>";
        }
    } else {
        echo "Error en la consulta: " . mysqli_error($conexion);
    }
}

mysqli_close($conexion);
?>
