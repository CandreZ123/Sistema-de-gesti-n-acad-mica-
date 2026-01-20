<?php
session_start();
include '../admin/conexion.php';

// Si ya hay sesión activa, redirigir
if (isset($_SESSION["NivelUsuario"])) {
    switch ($_SESSION["NivelUsuario"]) {
        case 1: header("Location: ../admin/admin.php"); exit;
        case 2: header("Location: ../docentes/docentes.php"); exit;
        case 3: header("Location: ../estudiantes/estudiantes.php"); exit;
        case 4: header("Location: ../directivos/directivos.php"); exit;
    }                                                                               
}

if (isset($_POST['usuario']) && isset($_POST['password'])) {
    $usuario = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $password = $_POST['password'];

    $log = mysqli_query($conexion, "SELECT * FROM usuarios WHERE NombreUsuario='$usuario' LIMIT 1");

    if (mysqli_num_rows($log) > 0) {
        $row = mysqli_fetch_array($log);
        $passBD = $row['PassUsuario']; 

        $loginCorrecto = false;

        // Verificar si la contraseña es hash
        if (password_verify($password, $passBD)) {
            $loginCorrecto = true;
        } elseif ($password === $passBD) {
            // Contraseña antigua en texto plano
            $loginCorrecto = true;
            // Migrar a hash
            $nuevoHash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conexion, "UPDATE usuarios SET PassUsuario='$nuevoHash' WHERE Codigo=".$row['Codigo']);
        }

        if ($loginCorrecto) {
            $_SESSION["NombreUsuario"] = $row['NombreUsuario']; 
            $_SESSION["NivelUsuario"] = $row['NivelUsuario']; 
            $_SESSION["Codigo"] = $row['Codigo']; 

            // Redirigir según nivel
            switch ($_SESSION["NivelUsuario"]) {
                case 1: header("Location: ../admin/admin.php"); exit;
                case 2: header("Location: ../docentes/docentes.php"); exit;
                case 3: header("Location: ../estudiantes/estudiantes.php"); exit;
                case 4: header("Location: ../directivos/directivos.php"); exit;
            }
        } else {
            echo '<script>alert("❌ Contraseña incorrecta."); window.location="../login.php";</script>';
        }

    } else {
        echo '<script>alert("❌ Usuario no encontrado."); window.location="../login.php";</script>';
    }
}
?>
