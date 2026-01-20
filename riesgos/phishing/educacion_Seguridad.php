
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>⚠️ Alerta de Phishing</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      background-color: #fefefe;
      font-family: Arial, sans-serif;
      padding: 2rem;
    }

    .alerta {
      max-width: 700px;
      margin: auto;
      background-color: #fff3cd;
      color: #856404;
      border: 1px solid #ffeeba;
      border-radius: 8px;
      padding: 2rem;
      box-shadow: 0 0 10px #ccc;
      animation: parpadeo 1s infinite alternate;
    }

    @keyframes parpadeo {
      from { box-shadow: 0 0 10px #ffc107; }
      to { box-shadow: 0 0 20px #dc3545; }
    }

    h2 {
      color: #dc3545;
      text-align: center;
    }

    ul {
      margin-top: 1rem;
      padding-left: 1.2rem;
    }

    .boton-volver {
      display: block;
      margin: 2rem auto 0;
      background-color: #dc3545;
      color: white;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s;
      text-align: center;
      text-decoration: none;
    }

    .boton-volver:hover {
      background-color: #c82333;
    }
  </style>
</head>
<body>
  <div class="alerta">
    <h2>⚠️ ¡Cuidado! Este fue un ejemplo de phishing</h2>
    <br>
    <p>Este formulario simulaba un intento de engaño diseñado para robar tus credenciales.</p>
    <p>Cuando ingresas tus datos en este tipo de formularios fraudulentos, la información se envía directamente a una base de datos controlada por el ciberdelincuente. Así, él puede acceder y almacenar todos tus datos personales, lo que puede usarse para suplantar tu identidad, cometer fraudes o acceder a tus cuentas.</p>
    <br>
    <p><strong>¿Cómo identificar un intento de phishing?</strong></p>
    <ul>
      <li>🚫 Correos o formularios que piden validar urgentemente tu cuenta.</li>
      <li>🔗 URLs falsas o con pequeños cambios (ej: "faceb00k.com").</li>
      <li>🔐 Solicitudes de contraseña en sitios no oficiales.</li>
      <li>📝 Errores gramaticales o de redacción sospechosos.</li>
    </ul>
    <br>
    <p><strong>Consejo:</strong> Nunca ingreses tu contraseña ni datos personales si no estás 100% seguro del sitio.</p>
    <p style="margin-top:1.5rem;">Esta demostración forma parte de una campaña de educación en ciberseguridad. 💻🔒</p>
    <a class="boton-volver" href="/Proyecto SIAD/riesgos/ciber.html">← Volver al inicio</a>
  </div>
</body>

</html>
