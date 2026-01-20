  <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <div class="container">
        <div class="navbar-header">
    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
    </button>
    <a class="navbar-brand" href="index.php">
        <img src="imagenes/Logo_ITST.png" class="logo-navbar">
    </a>
</div>

            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-right">
                            <li>
                                <a href="contacto.php"><i class="glyphicon glyphicon-phone"></i> Contacto</a>
                            </li>
                            <li>
                                <a href="galerias.php"><i class="glyphicon glyphicon-picture"></i> Galerias</a>
                            </li>
                            <li>
                                <a href="/proyecto SIAD/riesgos/riesgos.php"><i class="glyphicon glyphicon-exclamation-sign"></i>Riesgos Digitales</a>
                            </li>
                            <li>
                                <a href="ayuda.php"><i class="glyphicon glyphicon-exclamation-sign"></i> Ayuda</a>
                            </li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="glyphicon glyphicon-lock"></i> Administracion <b class="caret"></b></a>
                        <ul class="dropdown-menu">
                            <li>
                                <a href="admin/admin.php">Administrador</a>
                            </li>
                            <li>
                                <a href="docentes/docentes.php">Docentes</a>
                            </li>
                            <li>
                                <a href="estudiantes/estudiantes.php">Estudiantes</a>
                            </li>
                            <li>
                                <a href="directivos/directivos.php">Directivos</a>
                            </li>
                        </ul>
                    </li>
                     <li>
                        <a href="login.php"><i class="glyphicon glyphicon-user"></i> Login</a>
                     </li>
                </ul>

            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container -->
    </nav>

    <style>

/* NAVBAR FUTURISTA */
.navbar {
    background-color:rgba(66, 17, 31, 0.51) !important; 
    border: none;
    box-shadow: 0px 0px 15px rgba(255, 255, 255, 0.38); /* Sombra sutil blanca */
    min-height: 100px; /* Ajuste de altura */
    transition: all 0.3s ease-in-out;
}

/* ENLACES DEL NAVBAR */
.navbar-nav > li > a {
    color: #cccccc !important; /* Gris claro */
    font-size: 18px;
    padding-top: 35px;
    padding-bottom: 25px;
    text-transform: uppercase; /* Estilo futurista */
    font-weight: bold;
    transition: all 0.3s ease-in-out;
    text-transform: lowercase; 
    text-transform: capitalize; /* Primera letra en mayúscula */
}

/* EFECTO AL PASAR EL CURSOR */
.navbar-nav > li > a:hover {
    color: #ffffff !important; /* Blanco puro */
    text-shadow: 0px 0px 10px rgba(255, 255, 255, 0.4); /* Efecto glow suave */
}

/* MENÚ DESPLEGABLE */
.dropdown-menu {
    background: rgba(30, 30, 30, 0.95); /* Gris oscuro con transparencia */
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0px 0px 15px rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease-in-out;
}

/* ENLACES DEL MENÚ DESPLEGABLE */
.dropdown-menu > li > a {
    color: #dddddd !important; /* Gris claro */
    font-size: 16px;
    transition: all 0.3s ease-in-out;
}

/* EFECTO AL PASAR EL CURSOR EN EL MENÚ DESPLEGABLE */
.dropdown-menu > li > a:hover {
    background: rgba(255, 255, 255, 0.1); /* Suave fondo blanco al pasar */
    color: #ffffff !important;
    text-shadow: 0px 0px 8px rgba(255, 255, 255, 0.3);
}

/* AJUSTE DE ICONOS */
.navbar-nav > li > a i {
    margin-right: 8px;
    color: #aaaaaa; /* Gris medio */
    transition: all 0.3s ease-in-out;
}
/* EFECTO NEÓN EN ICONOS AL PASAR EL CURSOR */

.navbar-nav > li > a:hover i {
    color: rgb(5, 129, 80); /* Verde neón */
    text-shadow: 0px 0px 10px rgb(128, 0, 255); /* Efecto neón */
}


/* MENÚ DESPLEGABLE FUTURISTA */
.dropdown-menu {
    background: rgba(0, 0, 0, 0.85); /* Fondo oscuro con transparencia */
    border: 1px solid rgba(0, 255, 255, 0.3);
    box-shadow: 0px 0px 15px rgba(0, 255, 255, 0.4);
    transition: all 0.3s ease-in-out;
}

/* ENLACES DEL MENÚ DESPLEGABLE */
.dropdown-menu > li > a {
    color: #ffffff !important; /* Blanco puro */
    font-size: 16px;
    transition: all 0.3s ease-in-out;
}

/* EFECTO BRILLO AL PASAR EL CURSOR EN EL MENÚ DESPLEGABLE */
.dropdown-menu > li > a:hover {
    background: rgba(0, 255, 255, 0.2);
    color:rgb(35, 34, 35) !important;
    text-shadow: 0px 0px 10px #ff00ff;
}

/* AJUSTE DE ICONOS */
.navbar-nav > li > a i {
    margin-right: 8px;
    color:rgb(35, 35, 34); /* Azul neón */
    transition: all 0.3s ease-in-out;
}

/* EFECTO NEÓN EN ICONOS AL PASAR EL CURSOR */
.navbar-nav > li > a:hover i {
    color:rgb(5, 129, 80); /* Rosa neón */
    text-shadow: 0px 0px 10pxrgb(128, 0, 255);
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