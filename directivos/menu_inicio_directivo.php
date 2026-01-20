<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">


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
        <img src="/Proyecto SIAD/imagenes/Logo_ITST.png" class="logo-navbar">
    </a>
</div>
           <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
    <ul class="nav navbar-nav navbar-right">
        <li>
            <a href="/Proyecto SIAD/directivos/promedio_PorAsignatura.php">
                <i class="glyphicon glyphicon-book"></i> &nbsp; Reporte Por Asignatura
            </a>
        </li>
        <li>
            <a href="/Proyecto SIAD/directivos/promedio_general.php">
                <i class="glyphicon glyphicon-list"></i> &nbsp; Reporte General
            </a>
        </li>
        <li>
            <a href="/Proyecto SIAD/directivos/promedio_Asignadas_Entregadas.php">
                <i class="glyphicon glyphicon-education"></i> &nbsp; Reporte De Tareas
            </a>
        </li>
        <li>
            <a href="/Proyecto SIAD/directivos/cumplimiento_Docente.php">
                <i class="glyphicon glyphicon-stats"></i> &nbsp; Reporte Del Docente
            </a>
        </li>
        <li>
            <a href="../login/logout.php">
                <i class="glyphicon glyphicon-log-out"></i> &nbsp; Desconectarse
            </a>
        </li>
    </ul>
</div>


            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container -->
    </nav>


     <style>

/* Ajustar la altura y color de la barra de navegación */
.navbar {
    background-color: rgba(10, 82, 18, 0.45) !important; /* Morado oscuro */
    border: none;
    min-height: 100px; /* Ajusta la altura */
}

/* Asegurar que los enlaces sean visibles */
.navbar-nav > li > a {
    color: white !important;
    font-size: 16px;
    padding-top: 35px;
    padding-bottom: 25px;
}

/* Cambiar el color del menú desplegable */
.dropdown-menu {
    background-color: rgba(10, 82, 32, 0.77); /* Verde oscuro */
}

.dropdown-menu > li > a {
    color: white !important;
}

.dropdown-menu > li > a:hover {
    background-color: rgba(0, 64, 128, 0.7); /* Azul oscuro */
}

/* Ajustar íconos */
.navbar-nav > li > a i {
    margin-right: 5px;
    color: rgb(35, 35, 34); /* Gris oscuro */
    transition: all 0.3s ease-in-out;
}

/* Efecto neón en iconos al pasar el cursor */
.navbar-nav > li > a:hover i {
    color: rgb(5, 129, 80); /* Verde neón */
    text-shadow: 0px 0px 10px rgb(128, 0, 255); /* Efecto neón */
}


/* Efecto de neón con cambio de color */
@keyframes neonGlow {
    0% { filter: drop-shadow(0px 0px 5px rgba(251, 0, 255, 0.9)); }
    25% { filter: drop-shadow(0px 0px 15px rgba(0, 255, 255, 1)); }
    50% { filter: drop-shadow(0px 0px 25px rgba(255, 255, 0, 1)); }
    75% { filter: drop-shadow(0px 0px 15px rgba(255, 0, 25, 0.67)); }
    100% { filter: drop-shadow(0px 0px 5px rgba(28, 127, 64, 0.71)); }
}

/* Movimiento flotante */
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-5px); }
    100% { transform: translateY(0px); }
}

/* Aplicar efectos al logo en la navbar */
.logo-navbar {
    height: 80px; /* Tamaño del logo */
    animation: neonGlow 3s infinite alternate, float 3s ease-in-out infinite;
}


    </style>