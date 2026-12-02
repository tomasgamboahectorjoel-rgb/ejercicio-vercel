<?php
$nombre = isset($_GET['nombre']) ? htmlspecialchars($_GET['nombre']) : 'visitante';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Saludo</title>
</head>
<body style="font-family: Arial, sans-serif; text-align: center; margin-top: 80px;">
  <h1>Hola, <?php echo $nombre; ?></h1>
  <p>Prueba con <code>/saludo?nombre=TuNombre</code></p>
  <p><a href="/">Volver al inicio</a></p>
</body>
</html>
