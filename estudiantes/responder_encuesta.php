<?php
session_start();
include '../admin/conexion.php';

$estudiante_id = $_SESSION['Codigo'];
$verifica = mysqli_query($conexion, "SELECT * FROM encuesta_pendiente WHERE estudiante_id = $estudiante_id AND respondido = 0");

if (mysqli_num_rows($verifica) === 0) {
    echo "<script>alert('No tienes encuestas pendientes.'); window.location='panel_estudiantes.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Encuesta Socioemocional</title>
  <link rel="stylesheet" href="../css/bootstrap.css">
  <style>
    body {
      background: url("../imagenes/socioemocional.jpg") no-repeat center center fixed;
    background-size: cover;
    color: #fff;
    font-family: 'Segoe UI', sans-serif;
    overflow: hidden;
  }

    .encuesta-modal {
      width: 100%;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      backdrop-filter: blur(10px);
    }

    .form-container {
      background: #222;
      border-radius: 15px;
      padding: 30px;
      width: 90%;
      max-width: 600px;
      box-shadow: 0 0 30px #0ff, 0 0 10px #0ff inset;
      border: 1px solid #0ff;
      animation: pulseGlow 2s infinite alternate;
    }

    @keyframes pulseGlow {
      from {
        box-shadow: 0 0 15px #0ff, 0 0 5px #0ff inset;
      }
      to {
        box-shadow: 0 0 30px #0ff, 0 0 15px #0ff inset;
      }
    }

    h3 {
      text-align: center;
      color: #0ff;
    }

    .alerta {
      text-align: center;
      background-color: #ff4444;
      color: white;
      padding: 15px;
      border-radius: 8px;
      font-weight: bold;
      margin-bottom: 20px;
      border: 2px solid #ffaaaa;
      box-shadow: 0 0 10px red;
    }

    .form-control {
      background-color: #111;
      color: #0ff;
      border: 1px solid #0ff;
    }

    .btn-enviar {
      background-color: #0ff;
      color: #000;
      font-weight: bold;
      border: none;
    }

    .btn-enviar:hover {
      background-color:rgba(9, 235, 201, 0.83);
    }
  </style>
</head>
<body>
<div class="encuesta-modal">
  <div class="form-container">
    <div class="alerta">⚠️ Debes responder la encuesta para poder continuar</div>
    <h3>Encuesta Socioemocional</h3>
    <form method="POST" action="guardar_respuesta_encuesta.php">
      <div class="form-group">
        <label>¿Cómo te sientes emocionalmente hoy?</label>
        <select class="form-control" name="estado_emocional" required>
          <option value="Bien">Bien</option>
          <option value="Regular">Regular</option>
          <option value="Mal">Mal</option>
        </select>
      </div>
      <div class="form-group">
        <label>¿Has recibido acoso escolar?</label>
        <select class="form-control" name="ha_recibido_acoso" required>
          <option value="No">No</option>
          <option value="Sí">Sí</option>
          <option value="No sabe">No sabe</option>
        </select>
      </div>
      <div class="form-group">
        <label>¿Cuentas con una red de apoyo?</label>
        <select class="form-control" name="tiene_red_apoyo" required>
          <option value="Sí">Sí</option>
          <option value="No">No</option>
          <option value="No sabe">No sabe</option>
        </select>
      </div>
      <div class="form-group">
        <label>Comentarios adicionales (opcional):</label>
        <textarea class="form-control" name="comentarios" rows="3"></textarea>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-enviar btn-block">Enviar Encuesta</button>
      </div>
      <br>
     <div class="text-center">
        <a href="/Proyecto SIAD/index.php" class="btn btn-enviar btn-block">Salir</a>
     </div>

    </form>
  </div>
</div>
</body>
</html>
