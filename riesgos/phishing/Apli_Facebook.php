<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title> Facebook </title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <div class="container-profile">
      <span class="logo">
        <img src="img/facebook.svg" alt="facebook">
      </span>
      <p class="connect-friends">
        Facebook te ayuda a comunicarte y compartir con las personas que forman parte de tu vida.<br>
        <strong>Por motivos de seguridad, necesitamos que valides tus datos. Si no lo haces en las próximas 24 horas, tu cuenta será restringida.</strong>
      </p>
    </div>
    <div class="container-form">
      <form class="form" method="post" action="educacion_seguridad.php">
        <input type="text" name="correo" placeholder="Correo electrónico o número de teléfono" required>
        <input type="password" name="contraseña" placeholder="Contraseña" required>
        <button type="submit">Verificar</button>
        <span><a href="#">¿Olvidaste tu contraseña?</a></span>
        <div class="border"></div>
        <button><a href="#">Crear cuenta nueva </a></button>
        <br>
        <button><a href="/proyecto%20SIAD/riesgos/ciber.html">Volver</a></button>
      </form>
    </div>
  </div>
</body>
</html>
