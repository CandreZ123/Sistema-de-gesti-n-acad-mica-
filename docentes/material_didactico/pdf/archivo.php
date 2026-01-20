<?php 
include 'config.inc.php'; // Incluir la conexión correctamente

$db = new Conect_MySql(); // Crear la instancia de conexión

// Validar y sanitizar la entrada
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) { // Solo ejecutar si el ID es válido
    $sql = "SELECT * FROM material_didactico WHERE CodigoMaterial = $id";
    $query = $db->execute($sql);

    if ($datos = $db->fetch_row($query)) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Visualizar Archivo</title>
        </head>
        <body>
            <div align="center">
                <?php if ($datos['Archivo'] == "") { ?>
                    <p>No tiene archivos</p>
                <?php } else { ?>
                    <iframe src="archivos/<?php echo htmlspecialchars($datos['Archivo']); ?>" width="100%" height="650"></iframe>
                <?php } ?>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "<p>Error: No se encontró el material.</p>";
    }
} else {
    echo "<p>Error: ID no válido.</p>";
}
?>

