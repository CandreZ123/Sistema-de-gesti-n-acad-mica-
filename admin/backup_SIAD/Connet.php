<?php
error_reporting(E_PARSE);

// Configuración de la base de datos
define("USER", "root");
define("SERVER", "localhost");
define("BD", "siad");
define("PASS", "");

// Ruta donde se guardan los backups (ajustada para que sea consistente con el código de restauración)
define("BACKUP_PATH", "backup_SIAD/");

// Configuración de la zona horaria
date_default_timezone_set('America/Nicaragua');

// Conexión a la base de datos
$conexion = mysqli_connect(SERVER, USER, PASS, BD);

// Verificar conexión
if (!$conexion) {
    die("Error en la conexión a la base de datos: " . mysqli_connect_error());
}

// Definir la clase de conexión
class SGBD {
    public static function sql($query) {
        global $conexion; // Usar la conexión global
        
        if (!$conexion) {
            die("Error en la conexión a la base de datos");
        }

        mysqli_set_charset($conexion, "utf8");
        mysqli_autocommit($conexion, false);

        $result = mysqli_query($conexion, $query);
        
        if (!$result) {
            mysqli_rollback($conexion);
            die("Error en la consulta SQL: " . mysqli_error($conexion));
        }

        mysqli_commit($conexion);
        return $result;
    }

    // Función para limpiar inyección SQL
    public static function limpiarCadena($valor) {
        global $conexion;
        return mysqli_real_escape_string($conexion, strip_tags($valor));
    }
}
?>
