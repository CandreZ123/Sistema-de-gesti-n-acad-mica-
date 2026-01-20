<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
   
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <!-- Estilos personalizados -->
    <style>
        .navbar {
            background-color: rgba(57, 10, 82, 0.73) !important;
            border: none;
            box-shadow: 0px 0px 15px rgba(255, 255, 255, 0.1);
            min-height: 100px;
            transition: all 0.3s ease-in-out;
        }

        .navbar-nav > li > a {
            color: white !important;
            font-size: 18px;
            padding-top: 35px;
            padding-bottom: 25px;
            font-weight: bold;
            text-transform: capitalize;
            transition: all 0.3s ease-in-out;
        }

        .navbar-nav > li > a:hover {
            color: #ffffff !important;
            text-shadow: 0px 0px 10px rgba(255, 255, 255, 0.4);
        }

        .dropdown-menu {
            background: rgba(10, 82, 32, 0.77);
            border: 1px solid rgba(0, 255, 255, 0.3);
            box-shadow: 0px 0px 15px rgba(0, 255, 255, 0.4);
            transition: all 0.3s ease-in-out;
        }

        .dropdown-menu > li > a {
            color: white !important;
            font-size: 16px;
            transition: all 0.3s ease-in-out;
        }

        .dropdown-menu > li > a:hover {
            background: rgba(0, 64, 128, 0.7);
            color: rgb(35, 34, 35) !important;
            text-shadow: 0px 0px 10px #ff00ff;
        }

        .navbar-nav > li > a i {
            margin-right: 5px;
            color: rgb(35, 35, 34);
            transition: all 0.3s ease-in-out;
        }

        .navbar-nav > li > a:hover i {
            color: rgb(5, 129, 80);
            text-shadow: 0px 0px 10px rgb(128, 0, 255);
        }

        @keyframes neonGlow {
            0% { filter: drop-shadow(0px 0px 5px rgba(251, 0, 255, 0.9)); }
            25% { filter: drop-shadow(0px 0px 15px rgba(0, 255, 255, 1)); }
            50% { filter: drop-shadow(0px 0px 25px rgba(255, 255, 0, 1)); }
            75% { filter: drop-shadow(0px 0px 15px rgba(255, 0, 25, 0.67)); }
            100% { filter: drop-shadow(0px 0px 5px rgba(28, 127, 64, 0.71)); }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(0px); }
        }

        .logo-navbar {
            height: 80px;
            animation: neonGlow 3s infinite alternate, float 3s ease-in-out infinite;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="../index.php">
                <img src="../imagenes/Logo_ITST.png" class="logo-navbar">
            </a>
        </div>

        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
            <ul class="nav navbar-nav navbar-right">
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="glyphicon glyphicon-file"></i>&nbsp;&nbsp;Catálogos <b class="caret"></b>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="cuatrimestre.php">Nivel</a></li>
                        <li><a href="grupos.php">Grupos</a></li>
                        <li><a href="turnos.php">Turnos</a></li>
                        <li><a href="asignaturas.php">Asignaturas</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="glyphicon glyphicon-lock"></i> Administración <b class="caret"></b>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="docentes.php">Admin de Docentes</a></li>
                        <li><a href="estudiantes.php">Admin de Estudiantes</a></li>
                        <li><a href="planes_estudio.php">Plan de Estudio</a></li>
                        <li><a href="asignaciones.php">Asignaciones</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="glyphicon glyphicon-cog"></i>&nbsp;&nbsp;Herramientas <b class="caret"></b>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="usuarios.php">Permisos</a></li>
                        <li><a href="copias_seguridad2.php">Backup BD</a></li>
                        <li><a href="numero_asignaciones.php">Numeros Asignaciones</a></li>
                    </ul>
                </li>
                <li><a href="../login/logout.php"><i class="glyphicon glyphicon-off"></i> Desconectarse</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- jQuery primero, después Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

</body>
</html>
