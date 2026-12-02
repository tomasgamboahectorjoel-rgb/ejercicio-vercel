<?php
$fecha = date('d/m/Y H:i:s');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mi página en Vercel</title>
  <style>
    body { font-family: Arial, sans-serif; background: #111; color: #eee; text-align: center; margin-top: 80px; }
    a { color: #6cf; }
  </style>
</head>
<body>
  <h1>Hola desde Vercel con PHP</h1>
  <p>Fecha del servidor: <?php echo $fecha; ?> (UTC)</p>
  <p><a href="/saludo">Ir a la página de saludo</a></p>
</body>
</html>
