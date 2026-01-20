<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Ver Archivo</title>
    </head>
    <body>
        <?php
        include 'config.inc.php';
        $db = new Conect_MySql();

        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            $id = $_GET['id'];
            $sql = "SELECT archivo FROM entrega_tareas WHERE idEntregaTareas = $id";
            $query = $db->execute($sql);

            if ($datos = $db->fetch_row($query)) {
                if (!empty($datos['archivo'])) {
                    $archivo = rawurlencode($datos['archivo']); // Codifica espacios
                    $ruta = "archivos/" . $archivo;
                    
                    // Verificar si el archivo realmente existe en la carpeta
                    if (file_exists("archivos/" . $datos['archivo'])) {
                        echo '<div align="center">
                                <iframe src="' . $ruta . '" width="100%" height="650"></iframe>
                              </div>';
                    } else {
                        echo "<p style='color: red;'>⚠️ El archivo no existe en la carpeta.</p>";
                    }
                } else {
                    echo "<p style='color: red;'>⚠️ NO tiene archivos</p>";
                }
            } else {
                echo "<p style='color: red;'>⚠️ No se encontró el archivo en la base de datos.</p>";
            }
        } else {
            echo "<p style='color: red;'>⚠️ ID no válido.</p>";
        }
        ?>
    </body>
</html>
